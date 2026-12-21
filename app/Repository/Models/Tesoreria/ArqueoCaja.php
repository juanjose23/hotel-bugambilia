<?php

declare(strict_types=1);

namespace App\Repository\Models\Tesoreria;

use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

final class ArqueoCaja extends Model implements AuditableContract
{
    use Auditable;

    protected $table = 'tes_arqueos_caja';

    protected $guarded = ['id'];

    protected $casts = [
        'fondo_inicial' => 'decimal:2',
        'ingresos_efectivo' => 'decimal:2',
        'egresos_efectivo' => 'decimal:2',
        'devoluciones_efectivo' => 'decimal:2',
        'retiros' => 'decimal:2',
        'reposiciones' => 'decimal:2',
        'efectivo_esperado' => 'decimal:2',
        'efectivo_contado' => 'decimal:2',
        'diferencia' => 'decimal:2',
        'sobrante' => 'decimal:2',
        'faltante' => 'decimal:2',
        'usuario_id' => 'integer',
        'aprobado_por' => 'integer',
        'aprobado_at' => 'datetime',
    ];

    /** @return BelongsTo<SesionCaja, $this> */
    public function sesion(): BelongsTo
    {
        return $this->belongsTo(SesionCaja::class);
    }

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
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<User, $this> */
    public function aprobadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }
}
