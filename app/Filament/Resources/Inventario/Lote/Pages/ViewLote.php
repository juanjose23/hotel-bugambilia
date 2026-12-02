<?php

declare(strict_types=1);

namespace App\Filament\Resources\Inventario\Lote\Pages;

use App\Filament\Resources\Inventario\Lote\LoteResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewLote extends ViewRecord
{
    protected static string $resource = LoteResource::class;

    protected function getHeaderActions(): array
    {
        return [Action::make('etiqueta')->label('Imprimir etiqueta')->icon('heroicon-o-printer')
            ->url(fn (): string => route('admin.inventario.lotes.etiqueta', ['lote' => $this->getRecord()->getKey()]))->openUrlInNewTab()];
    }
}
