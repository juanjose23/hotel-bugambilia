<?php

namespace App\Repository\Models\Monedas;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

/**
 * @property int $id
 * @property Carbon $fecha
 * @property int $moneda_origen_id
 * @property int $moneda_destino_id
 * @property float $tasa
 * @property-read Moneda $monedaOrigen
 * @property-read Moneda $monedaDestino
 */
class TasaCambio extends Model implements AuditableContract
{
    use Auditable, SoftDeletes;

    protected $table = 'tasas_cambio';

    protected $guarded = ['id'];

    protected $casts = [
        'fecha' => 'date:Y-m-d',
        'tasa' => 'decimal:4',
        'es_fija' => 'boolean',
    ];

    /** @return BelongsTo<Moneda, $this> */
    public function monedaOrigen(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'moneda_origen_id');
    }

    /** @return BelongsTo<Moneda, $this> */
    public function monedaDestino(): BelongsTo
    {
        return $this->belongsTo(Moneda::class, 'moneda_destino_id');
    }

    public static function resolverTasa(\DateTimeInterface|string $fecha, string $origenCodigo = 'USD', string $destinoCodigo = 'NIO'): ?self
    {
        $fechaString = $fecha instanceof \DateTimeInterface ? $fecha->format('Y-m-d') : $fecha;

        $origen = Moneda::where('codigo', $origenCodigo)->first();
        $destino = Moneda::where('codigo', $destinoCodigo)->first();

        if (! $origen || ! $destino) {
            return null;
        }

        return self::query()
            ->where('moneda_origen_id', $origen->id)
            ->where('moneda_destino_id', $destino->id)
            ->where('fecha', '<=', $fechaString)
            ->latest('fecha')
            ->first();
    }

    public static function obtenerTasa(\DateTimeInterface|string $fecha, string $origenCodigo = 'USD', string $destinoCodigo = 'NIO'): float
    {
        return (float) (self::resolverTasa($fecha, $origenCodigo, $destinoCodigo)->tasa ?? 1.0);
    }
}
