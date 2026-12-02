<?php

declare(strict_types=1);

namespace App\Repository\Models\Shared;

use Illuminate\Database\Eloquent\Model;

/** @property string $folio */
final class SolicitudPublica extends Model
{
    protected $table = 'solicitudes_publicas';

    protected $guarded = ['id'];

    protected $casts = ['fecha_solicitada' => 'date'];
}
