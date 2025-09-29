<?php

namespace App\Filament\Admin\Resources\CarouselImages\Pages;

use App\Filament\Admin\Resources\CarouselImages\CarouselImageResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCarouselImage extends EditRecord
{
    protected static string $resource = CarouselImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
