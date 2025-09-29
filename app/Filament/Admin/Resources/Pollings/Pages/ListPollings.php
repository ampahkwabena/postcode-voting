<?php

namespace App\Filament\Admin\Resources\Pollings\Pages;

use App\Filament\Admin\Resources\Pollings\PollingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPollings extends ListRecords
{
    protected static string $resource = PollingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
