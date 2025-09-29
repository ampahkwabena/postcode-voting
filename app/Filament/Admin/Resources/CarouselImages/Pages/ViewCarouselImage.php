<?php

namespace App\Filament\Admin\Resources\CarouselImages\Pages;

use App\Filament\Admin\Resources\CarouselImages\CarouselImageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCarouselImage extends ViewRecord
{
    protected static string $resource = CarouselImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
