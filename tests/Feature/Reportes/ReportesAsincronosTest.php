<?php

declare(strict_types=1);

use App\BusinessLogic\Shared\Reportes\DecidirModoReporte;
use App\BusinessLogic\Shared\Reportes\ReporteDispatcher;
use App\Enums\Reportes\FormatoReporte;
use App\Filament\Pages\Inventario\ReportesInventario;
use App\Interactors\Reportes\SolicitarGeneracionReporte;
use App\Jobs\GenerarReporteJob;
use App\Repository\Models\User;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
    $this->solicitante = User::factory()->create(['is_admin' => true]);
    $this->solicitante->assignRole('super_admin');
    $this->actingAs($this->solicitante);
});

test('la política respeta umbral, listado, solicitud explícita y falso textual', function (): void {
    $politica = new DecidirModoReporte;
    expect($politica->debeIrABackground(['fecha_inicio' => '2026-01-01', 'fecha_fin' => '2026-02-01']))->toBeFalse()
        ->and($politica->debeIrABackground(['fecha_inicio' => '2026-01-01', 'fecha_fin' => '2026-02-02', 'directo' => 1]))->toBeTrue()
        ->and($politica->debeIrABackground(['segundo_plano' => 'false']))->toBeFalse()
        ->and($politica->debeIrABackground(['segundo_plano' => 'true']))->toBeTrue()
        ->and($politica->debeIrABackground([], 31, true))->toBeTrue()
        ->and($politica->debeIrABackground([], 31, false))->toBeFalse();
});

test('las descargas HTTP pesadas PDF y Excel devuelven seguimiento sin ejecutar el generador', function (string $formato): void {
    Queue::fake();
    $url = route('admin.inventario.reportes.stock-producto.'.$formato, ['directo' => 1, 'forzar_directo' => 1, 'categoria_id' => 123]);
    $respuesta = $this->getJson($url)->assertStatus(202)->assertJsonPath('estado', 'pendiente');
    $token = $respuesta->json('token');
    Queue::assertPushed(GenerarReporteJob::class, function (GenerarReporteJob $job) use ($token, $formato): bool {
        return $job->token === $token && $job->connection === 'database' && $job->formato === ($formato === 'pdf' ? 'pdf' : 'excel') && $job->parametros['categoria_id'] == 123;
    });
    $this->getJson($respuesta->json('url'))->assertStatus(202)->assertJsonPath('estado', 'pendiente');
    expect(is_file(storage_path('app/temp-reportes/'.$token.'.'.($formato === 'pdf' ? 'pdf' : 'xlsx'))))->toBeFalse();
})->with(['pdf', 'excel']);

test('Excel en cola produce un XLSX privado válido, descargable y una sola notificación de éxito', function (): void {
    Queue::fake();
    $solicitud = app(SolicitarGeneracionReporte::class)->ejecutar('stock', ['categoria_id' => null], FormatoReporte::Excel);
    $trabajo = Queue::pushed(GenerarReporteJob::class)->first();
    $trabajo->handle();
    $trabajo->handle();
    $ruta = storage_path('app/temp-reportes/'.$solicitud->token.'.xlsx');
    $zip = new ZipArchive;
    expect($zip->open($ruta))->toBeTrue();
    expect($zip->locateName('xl/workbook.xml'))->not->toBeFalse();
    $zip->close();
    $url = route('admin.reportes.visor', ['token' => $solicitud->token]);
    $this->getJson($url)->assertOk()->assertJsonPath('estado', 'listo');
    $this->get($url)->assertOk()->assertSee('Descargar reporte');
    $descarga = $this->get($url.'?descargar=1')->assertOk()->assertHeader('Content-Type', FormatoReporte::Excel->mime());
    expect(substr($descarga->streamedContent(), 0, 2))->toBe('PK');
    expect($this->solicitante->notifications()->get()->filter(fn ($n) => str_contains(strtolower($n->data['title'] ?? ''), 'listo'))->count())->toBe(1);
    expect(is_file(storage_path('app/public/reports/'.basename($ruta))))->toBeFalse();
});

test('worker genera PDF y descarga privada desde la misma solicitud', function (): void {
    Queue::fake();
    $solicitud = app(SolicitarGeneracionReporte::class)->ejecutar('HTB-INV-001', []);
    Queue::pushed(GenerarReporteJob::class)->first()->handle();
    $url = route('admin.reportes.visor', ['token' => $solicitud->token]);
    $respuesta = $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf');
    expect(substr($respuesta->streamedContent(), 0, 5))->toBe('%PDF-');
});

test('un usuario ajeno no consulta ni elimina una solicitud vencida de otro', function (): void {
    Queue::fake();
    $solicitud = app(SolicitarGeneracionReporte::class)->ejecutar('HTB-INV-001', []);
    $meta = cache()->get('reporte_meta_'.$solicitud->token);
    $meta['expires_at'] = now()->subMinute()->timestamp;
    cache()->put('reporte_meta_'.$solicitud->token, $meta, 3600);
    $this->actingAs(User::factory()->create(['is_admin' => false]));
    $this->getJson(route('admin.reportes.visor', ['token' => $solicitud->token]))->assertForbidden();
    expect(cache()->has('reporte_meta_'.$solicitud->token))->toBeTrue();
});

test('fallo definitivo actualiza el enlace sin exponer detalles internos', function (): void {
    Queue::fake();
    $solicitud = app(SolicitarGeneracionReporte::class)->ejecutar('HTB-INV-001', []);
    $job = Queue::pushed(GenerarReporteJob::class)->first();
    $job->failed(null);
    $this->getJson(route('admin.reportes.visor', ['token' => $solicitud->token]))->assertStatus(422)->assertJsonPath('estado', 'fallido');
});

test('listado temporal corto mantiene descarga directa y rechaza rangos inválidos', function (): void {
    Queue::fake();
    $servicio = app(SolicitarGeneracionReporte::class);
    expect($servicio->ejecutar('movimientos', ['fecha_inicio' => '2026-01-01', 'fecha_fin' => '2026-01-20'])->token)->toBeNull();
    expect(fn () => $servicio->ejecutar('movimientos', ['fecha_inicio' => '2026-02-30', 'fecha_fin' => '2026-03-01']))->toThrow(ValidationException::class);
    expect(fn () => $servicio->ejecutar('movimientos', ['fecha_inicio' => '2026-02-02', 'fecha_fin' => '2026-01-01']))->toThrow(ValidationException::class);
    Queue::assertNothingPushed();
});

test('los trece formatos Excel existentes están registrados en el dispatcher', function (): void {
    foreach (['001', '002', '004', '005', '006', '007', '008', '009', '010', '012', '013'] as $numero) {
        expect(ReporteDispatcher::soportaFormato('HTB-INV-'.$numero, FormatoReporte::Excel))->toBeTrue();
    }
    expect(ReporteDispatcher::soportaFormato('HTB-ACT-001', FormatoReporte::Excel))->toBeTrue()
        ->and(ReporteDispatcher::soportaFormato('HTB-SER-001', FormatoReporte::Excel))->toBeTrue()
        ->and(ReporteDispatcher::soportaFormato('HTB-FIN-001', FormatoReporte::Excel))->toBeFalse();
});

test('la página Excel muestra progreso en lugar de anunciar archivo generado', function (): void {
    Queue::fake();
    $pagina = app(ReportesInventario::class);
    $pagina->procesarDescargaReporte('inventario', 'stock', ['bodega_id' => 9], FormatoReporte::Excel);
    expect($pagina->reporteListoUrl)->toBeNull()->and($pagina->reporteEnProcesoUrl)->not->toBeNull();
    Queue::assertPushed(GenerarReporteJob::class, fn (GenerarReporteJob $job): bool => $job->formato === 'excel' && $job->parametros['bodega_id'] === 9);
});
