<?php

declare(strict_types=1);

namespace App\Filament\Resources\SolicitudesPortal\Pages;

use App\Filament\Resources\SolicitudesPortal\SolicitudPortalResource;
use Filament\Resources\Pages\ListRecords;

final class ListSolicitudesPortal extends ListRecords
{
    protected static string $resource = SolicitudPortalResource::class;
}
