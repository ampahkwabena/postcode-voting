<?php

namespace App\Filament\Admin\Resources\VotingDates;

use App\Filament\Admin\Resources\VotingDates\Pages\CreateVotingDate;
use App\Filament\Admin\Resources\VotingDates\Pages\EditVotingDate;
use App\Filament\Admin\Resources\VotingDates\Pages\ListVotingDates;
use App\Filament\Admin\Resources\VotingDates\Pages\ViewVotingDate;
use App\Filament\Admin\Resources\VotingDates\Schemas\VotingDateForm;
use App\Filament\Admin\Resources\VotingDates\Schemas\VotingDateInfolist;
use App\Filament\Admin\Resources\VotingDates\Tables\VotingDatesTable;
use App\Models\VotingDate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VotingDateResource extends Resource
{
    protected static ?string $model = VotingDate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'VotingDate';

    public static function form(Schema $schema): Schema
    {
        return VotingDateForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VotingDateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VotingDatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVotingDates::route('/'),
            // 'create' => CreateVotingDate::route('/create'),
            // 'view' => ViewVotingDate::route('/{record}'),
            // 'edit' => EditVotingDate::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
