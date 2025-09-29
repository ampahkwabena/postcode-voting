<?php

namespace App\Filament\Admin\Resources\VotingDates\Pages;

use App\Filament\Admin\Resources\VotingDates\VotingDateResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVotingDate extends ViewRecord
{
    protected static string $resource = VotingDateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
