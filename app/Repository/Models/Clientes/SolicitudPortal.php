<?php

declare(strict_types=1);

namespace App\Repository\Models\Clientes;

use App\Repository\Models\Reservas\Reserva;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $reserva_id
 * @property int|null $reservable_id
 * @property int $usuario_id
 * @property string $tipo
 * @property string $estado
 * @property array{habitacion_nombre?: string, nombre?: string, servicio_id?: int, cantidad?: float, precio_unitario?: float, moneda_id?: int, precio_origen?: float, moneda_origen_id?: int, total?: float, notas?: string|null, requiere_reserva?: bool, solicitado?: array<string, mixed>, propuesta?: array{total: float}, total_anterior?: float, version_reserva?: string|null, vence?: string} $datos
 * @property list<array{estado: string, fecha: string, usuario_id?: int, respuesta?: string|null}> $historial
 * @property Carbon|null $programada_para
 */
final class SolicitudPortal extends Model
{
    protected $table = 'portal_solicitudes';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['datos' => 'array', 'historial' => 'array', 'programada_para' => 'datetime'];
    }

    /** @return BelongsTo<Reserva, $this> */
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }
}
