<?php

namespace App\Filament\Admin\Resources\VotingDates\Pages;

use App\Filament\Admin\Resources\VotingDates\VotingDateResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVotingDate extends EditRecord
{
    protected static string $resource = VotingDateResource::class;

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
