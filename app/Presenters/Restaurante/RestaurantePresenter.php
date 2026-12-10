<?php

declare(strict_types=1);

namespace App\Presenters\Restaurante;

use App\BusinessLogic\Restaurante\ConfiguracionRestaurante;
use App\Repository\Models\Espacios\Espacio;
use App\Repository\Models\Restaurante\Plato;
use App\Repository\Persistencia\Restaurante\RestauranteRepositorioInterface;
use Illuminate\Support\Str;

final class RestaurantePresenter
{
    /** @var list<string> */
    private const array IMAGENES_RESTAURANTE_FALLBACK = [
        '/images/service-events.webp',
        '/images/service-bartender.webp',
        '/images/terrace.webp',
    ];

    /** @var list<string> */
    private const array KEYWORDS_CHEF = ['lomo', 'filete', 'camarones'];

    /** @var list<string> */
    private const array KEYWORDS_FAVORITO = ['tres leches', 'nachos'];

    /** @var list<string> */
    private const array KEYWORDS_FRESCO = ['pescado', 'ceviche'];

    public function __construct(
        private readonly RestauranteRepositorioInterface $repositorio,
        private readonly ConfiguracionRestaurante $configuracion,
    ) {}

    /**
     * @return array{
     *     restaurante: array<string, mixed>|null,
     *     ambientes: array<int, array<string, mixed>>,
     *     mesas: array<int, array<string, mixed>>,
     *     menu: array<int, array<string, mixed>>,
     * }
     */
    public function restaurante(?Espacio $restaurante): array
    {
        if ($restaurante === null) {
            return [
                'restaurante' => null,
                'ambientes' => [],
                'mesas' => [],
                'menu' => [],
            ];
        }

        $mesas = $this->mesas($restaurante->id);

        return [
            'restaurante' => $this->restauranteDetalle($restaurante),
            'ambientes' => $this->ambientes($restaurante, $mesas),
            'mesas' => $mesas,
            'menu' => $this->menu(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function restauranteDetalle(Espacio $restaurante): array
    {
        $meta = $this->decodificarMeta($restaurante->meta_datos);
        $imagenes = $this->imagenesDe($restaurante);

        return [
            'id' => $restaurante->id,
            'nombre' => $restaurante->nombre ?? 'Restaurante Bugambilias',
            'descripcion' => $restaurante->descripcion ?? 'Experiencia gastronómica excepcional en Estelí. Sabores locales e internacionales en ambientes acogedores.',
            'capacidad' => $restaurante->capacidad_personas ?? 40,
            'imagenes' => $imagenes ?: self::IMAGENES_RESTAURANTE_FALLBACK,
            'tipo_cocina' => $meta['tipo_cocina'] ?? 'Nicaragüense e Internacional',
            'tipo_servicio' => $meta['tipo_servicio'] ?? 'A la carta / Gourmet',
            'horario_desayuno' => $meta['horario_desayuno'] ?? '07:00 - 10:30 AM',
            'horario_almuerzo' => $meta['horario_almuerzo'] ?? '12:00 - 03:30 PM',
            'horario_cena' => $meta['horario_cena'] ?? '06:00 - 10:00 PM',
            'horarios_servicio' => $this->horariosServicio($meta),
            'whatsapp_reservas' => $meta['whatsapp_reservas'] ?? $this->configuracion->whatsapp(),
            'telefono_reservas' => $meta['telefono_reservas'] ?? $this->configuracion->telefono(),
        ];
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return list<array{turno: string, horario: string}>
     */
    private function horariosServicio(array $meta): array
    {
        $definiciones = [
            'Desayuno' => $meta['horario_desayuno'] ?? '07:00 - 10:30 AM',
            'Almuerzo' => $meta['horario_almuerzo'] ?? '12:00 - 03:30 PM',
            'Cena' => $meta['horario_cena'] ?? '06:00 - 10:00 PM',
        ];

        $horarios = [];

        foreach ($definiciones as $turno => $horario) {
            if (is_string($horario) && trim($horario) !== '') {
                $horarios[] = ['turno' => $turno, 'horario' => $horario];
            }
        }

        return $horarios;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function mesas(int $restauranteId): array
    {
        return $this->repositorio
            ->obtenerMesasDeRestaurante($restauranteId)
            ->map(fn (Espacio $mesa): array => $this->mesa($mesa))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function mesa(Espacio $mesa): array
    {
        $meta = $this->decodificarMeta($mesa->meta_datos);
        $ubicacionNombre = $mesa->ubicacion !== null ? (string) $mesa->ubicacion->nombre : 'Salón Principal';

        $zonaRestaurante = is_string($meta['zona_restaurante'] ?? null) ? $meta['zona_restaurante'] : 'Salón Principal';

        $zona = $mesa->ubicacion !== null
            ? (string) $mesa->ubicacion->nombre
            : $zonaRestaurante;

        return [
            'id' => $mesa->id,
            'nombre' => $mesa->nombre ?? '',
            'capacidad' => $mesa->capacidad_personas ?? 2,
            'tipo_mesa' => $meta['tipo_mesa'] ?? 'cuadrada',
            'zona' => $zona,
            'orden' => (int) ($mesa->orden ?? 0),
            'ubicacion' => $ubicacionNombre,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $mesas
     * @return array<int, array<string, mixed>>
     */
    public function ambientes(Espacio $restaurante, array $mesas): array
    {
        $imagenesRestaurante = $this->imagenesDe($restaurante);
        $ambientesBD = $this->repositorio->obtenerAmbientesDeRestaurante($restaurante->id);

        $ambientes = $ambientesBD
            ->map(fn (Espacio $amb): array => $this->ambiente($amb, $mesas, $imagenesRestaurante))
            ->values()
            ->all();

        return $ambientes ?: $this->ambientesFallback($restaurante, $mesas);
    }

    /**
     * @param  array<int, array<string, mixed>>  $mesas
     * @param  list<string>  $imagenesRestaurante
     * @return array<string, mixed>
     */
    private function ambiente(Espacio $amb, array $mesas, array $imagenesRestaurante): array
    {
        $meta = $this->decodificarMeta($amb->meta_datos);
        $zona = is_string($meta['zona_restaurante'] ?? null) ? $meta['zona_restaurante'] : 'interior';
        $imagenes = $this->imagenesDe($amb);

        /** @var list<string> $caracteristicas */
        $caracteristicas = is_array($meta['caracteristicas'] ?? null)
            ? $meta['caracteristicas']
            : ['Musica de Fondo', 'Iluminacion Calida', 'Atencion Personalizada'];

        $mesasDeZona = array_values(array_filter($mesas, fn (array $m): bool => $m['zona'] === $zona));

        return [
            'id' => $amb->id,
            'codigo' => $amb->codigo,
            'nombre' => $amb->nombre,
            'tipo' => $amb->tipo->value,
            'capacidad' => $amb->capacidad_personas ?? 20,
            'descripcion' => $amb->descripcion ?? 'Ambiente disenado para ofrecer una velada gastronomica inigualable.',
            'zona' => $zona,
            'caracteristicas' => $caracteristicas,
            'imagenes' => $imagenes ?: ($imagenesRestaurante ?: self::IMAGENES_RESTAURANTE_FALLBACK),
            'mesas_count' => count($mesasDeZona),
            'mesas' => $mesasDeZona,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $mesas
     * @return list<array<string, mixed>>
     */
    private function ambientesFallback(Espacio $restaurante, array $mesas): array
    {
        $imagenesRestaurante = $this->imagenesDe($restaurante);
        $zonas = [];

        foreach ($mesas as $mesa) {
            $zona = is_string($mesa['zona'] ?? null) && trim($mesa['zona']) !== ''
                ? trim($mesa['zona'])
                : 'General';

            $zonas[$zona][] = $mesa;
        }

        $ambientes = [];

        foreach ($zonas as $zona => $mesasDeZona) {
            $capacidad = array_sum(array_map(
                static function (array $mesa): int {
                    $capacidadMesa = $mesa['capacidad'] ?? null;

                    return is_numeric($capacidadMesa) ? (int) $capacidadMesa : 0;
                },
                $mesasDeZona,
            ));

            $ambientes[] = [
                'id' => 0,
                'codigo' => 'ZONA-'.mb_strtoupper(Str::slug($zona)),
                'nombre' => $zona,
                'tipo' => 'ambiente',
                'capacidad' => $capacidad,
                'descripcion' => '',
                'zona' => $zona,
                'caracteristicas' => [],
                'imagenes' => $imagenesRestaurante ?: self::IMAGENES_RESTAURANTE_FALLBACK,
                'mesas_count' => count($mesasDeZona),
                'mesas' => $mesasDeZona,
            ];
        }

        return $ambientes;
    }

    /**
     * @return list<string>
     */
    private function imagenesDe(Espacio $espacio): array
    {
        return array_values(
            $espacio->imagenes
                ->pluck('url')
                ->map(static fn (mixed $url): string => is_string($url) ? $url : '')
                ->filter(static fn (string $url): bool => $url !== '')
                ->all(),
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function menu(): array
    {
        return $this->repositorio
            ->obtenerMenuPublico()
            ->map(fn (Plato $p): array => $this->plato($p))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function plato(Plato $p): array
    {
        $precio = $p->precios->first();
        $img = $p->imagenes->first();
        $catNombre = $p->categoria->nombre ?? 'Especialidades';
        $catCodigo = $p->categoria->codigo ?? 'RESTAURANTE';

        return [
            'id' => $p->id,
            'nombre' => $p->nombre,
            'descripcion' => $p->descripcion ?? '',
            'categoria' => $catNombre,
            'categoria_codigo' => $catCodigo,
            'precio' => $precio ? (float) (string) $precio->precio : null,
            'moneda' => $precio?->moneda->simbolo ?? 'C$',
            'imagen' => $img->url ?? $this->obtenerImagenMenuFallback($catNombre),
            'etiquetas' => $this->resolverEtiquetasPlato($p->nombre),
            'tiempo_preparacion' => $p->tiempo_preparacion ?? '15 - 25 min',
            'disponible' => true,
        ];
    }

    /**
     * @return list<string>
     */
    private function resolverEtiquetasPlato(string $nombre): array
    {
        $nombreLower = mb_strtolower($nombre);
        $etiquetas = [];

        foreach (self::KEYWORDS_CHEF as $keyword) {
            if (str_contains($nombreLower, $keyword)) {
                $etiquetas[] = 'Especialidad del Chef';
                break;
            }
        }

        foreach (self::KEYWORDS_FAVORITO as $keyword) {
            if (str_contains($nombreLower, $keyword)) {
                $etiquetas[] = 'Favorito de la Casa';
                break;
            }
        }

        foreach (self::KEYWORDS_FRESCO as $keyword) {
            if (str_contains($nombreLower, $keyword)) {
                $etiquetas[] = 'Ingredientes Frescos';
                break;
            }
        }

        return $etiquetas;
    }

    private function obtenerImagenMenuFallback(string $categoria): string
    {
        $cat = mb_strtolower($categoria);

        if (str_contains($cat, 'entrada')) {
            return '/images/service-kitchen.png';
        }

        if (str_contains($cat, 'postre')) {
            return '/images/terrace.jpg';
        }

        if (str_contains($cat, 'bebida') || str_contains($cat, 'coctel')) {
            return '/images/service-bartender.png';
        }

        return '/images/service-kitchen.png';
    }

    /**
     * @return array<string, mixed>
     */
    private function decodificarMeta(mixed $datos): array
    {
        if (is_string($datos)) {
            $decoded = json_decode($datos, true);

            return is_array($decoded) ? $decoded : [];
        }

        return is_array($datos) ? $datos : [];
    }
}
