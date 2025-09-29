<?php

namespace App\Filament\Admin\Resources\Pollings;

use App\Filament\Admin\Resources\Pollings\Pages\CreatePolling;
use App\Filament\Admin\Resources\Pollings\Pages\EditPolling;
use App\Filament\Admin\Resources\Pollings\Pages\ListPollings;
use App\Filament\Admin\Resources\Pollings\Schemas\PollingForm;
use App\Filament\Admin\Resources\Pollings\Tables\PollingsTable;
use App\Models\Polling;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PollingResource extends Resource
{
    protected static ?string $model = Polling::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Polling';

    public static function form(Schema $schema): Schema
    {
        return PollingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PollingsTable::configure($table);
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
            'index' => ListPollings::route('/'),
            // 'create' => CreatePolling::route('/create'),
            // 'edit' => EditPolling::route('/{record}/edit'),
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
