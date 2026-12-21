<?php

declare(strict_types=1);

namespace App\Repository\Models\Tesoreria;

use App\Enums\Tesoreria\EstadoEntregaTurno;
use App\Repository\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

final class EntregaTurnoCaja extends Model implements AuditableContract
{
    use Auditable;

    protected $table = 'tes_entregas_turno_caja';

    protected $guarded = ['id'];

    protected $casts = [
        'estado' => EstadoEntregaTurno::class,
        'conteo' => 'array',
        'solicitado_at' => 'datetime',
        'recibido_at' => 'datetime',
    ];

    /** @return BelongsTo<SesionCaja, $this> */
    public function sesion(): BelongsTo
    {
        return $this->belongsTo(SesionCaja::class);
    }

    /** @return BelongsTo<User, $this> */
    public function origen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'origen_id');
    }

    /** @return BelongsTo<User, $this> */
    public function destino(): BelongsTo
    {
        return $this->belongsTo(User::class, 'destino_id');
    }

    /** @return BelongsTo<User, $this> */
    public function recibidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recibido_por');
    }

    /** @return HasOne<SaldoSesionCaja, $this> */
    public function saldoSesion(): HasOne
    {
        return $this->hasOne(SaldoSesionCaja::class, 'sesion_id', 'sesion_id');
    }
}
