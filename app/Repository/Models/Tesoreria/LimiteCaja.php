<?php

declare(strict_types=1);

namespace App\Repository\Models\Tesoreria;

use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

final class LimiteCaja extends Model implements AuditableContract
{
    use Auditable;

    protected $table = 'tes_limites_caja';

    protected $guarded = ['id'];

    protected $casts = [
        'fondo_inicial_minimo' => 'decimal:2',
        'fondo_inicial_maximo' => 'decimal:2',
        'efectivo_maximo_permitido' => 'decimal:2',
        'efectivo_minimo_operativo' => 'decimal:2',
        'importe_maximo_retiro' => 'decimal:2',
        'importe_maximo_egreso' => 'decimal:2',
        'importe_maximo_devolucion' => 'decimal:2',
        'diferencia_maxima_arqueo' => 'decimal:2',
        'importe_maximo_por_cajero' => 'decimal:2',
        'creada_por' => 'integer',
        'actualizada_por' => 'integer',
    ];

    /** @return BelongsTo<Caja, $this> */
    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class);
    }

    /** @return BelongsTo<Moneda, $this> */
    public function moneda(): BelongsTo
    {
        return $this->belongsTo(Moneda::class);
    }

    /** @return BelongsTo<User, $this> */
    public function creadaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creada_por');
    }

    /** @return BelongsTo<User, $this> */
    public function actualizadaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actualizada_por');
    }
}
