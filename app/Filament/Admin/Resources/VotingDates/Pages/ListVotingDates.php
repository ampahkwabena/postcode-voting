<?php

namespace App\Filament\Admin\Resources\VotingDates\Pages;

use App\Filament\Admin\Resources\VotingDates\VotingDateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVotingDates extends ListRecords
{
    protected static string $resource = VotingDateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
