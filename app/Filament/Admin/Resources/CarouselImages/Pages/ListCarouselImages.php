<?php

namespace App\Filament\Admin\Resources\CarouselImages\Pages;

use App\Filament\Admin\Resources\CarouselImages\CarouselImageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCarouselImages extends ListRecords
{
    protected static string $resource = CarouselImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
