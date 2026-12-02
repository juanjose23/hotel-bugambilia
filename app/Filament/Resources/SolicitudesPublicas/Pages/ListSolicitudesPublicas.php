<?php

declare(strict_types=1);

namespace App\Filament\Resources\SolicitudesPublicas\Pages;

use App\Filament\Resources\SolicitudesPublicas\SolicitudPublicaResource;
use Filament\Resources\Pages\ListRecords;

final class ListSolicitudesPublicas extends ListRecords
{
    protected static string $resource = SolicitudPublicaResource::class;
}
