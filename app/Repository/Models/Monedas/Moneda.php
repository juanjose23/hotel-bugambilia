<?php

namespace App\Repository\Models\Monedas;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

/**
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 * @property string $simbolo
 * @property bool $es_predeterminada
 */
class Moneda extends Model implements AuditableContract
{
    use Auditable, SoftDeletes;

    protected $table = 'monedas';

    protected $guarded = ['id'];

    protected $casts = [
        'es_predeterminada' => 'boolean',
    ];

    protected static function booted(): void
    {
        $olvidarCacheMonedas = static function (): void {
            Cache::forget('monedas:simbolos');
            Cache::forget('monedas:predeterminada');
            Cache::forget('monedas:predeterminada:v2');
        };

        self::saved($olvidarCacheMonedas);
        self::deleted($olvidarCacheMonedas);
        self::restored($olvidarCacheMonedas);
    }
}
