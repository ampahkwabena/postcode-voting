<?php

namespace App\Filament\Admin\Resources\CarouselImages;

use App\Filament\Admin\Resources\CarouselImages\Pages\CreateCarouselImage;
use App\Filament\Admin\Resources\CarouselImages\Pages\EditCarouselImage;
use App\Filament\Admin\Resources\CarouselImages\Pages\ListCarouselImages;
use App\Filament\Admin\Resources\CarouselImages\Pages\ViewCarouselImage;
use App\Filament\Admin\Resources\CarouselImages\Schemas\CarouselImageForm;
use App\Filament\Admin\Resources\CarouselImages\Schemas\CarouselImageInfolist;
use App\Filament\Admin\Resources\CarouselImages\Tables\CarouselImagesTable;
use App\Models\CarouselImage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CarouselImageResource extends Resource
{
    protected static ?string $model = CarouselImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'CarouselImage';

    public static function form(Schema $schema): Schema
    {
        return CarouselImageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CarouselImageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CarouselImagesTable::configure($table);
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
            'index' => ListCarouselImages::route('/'),
            // 'create' => CreateCarouselImage::route('/create'),
            // 'view' => ViewCarouselImage::route('/{record}'),
            // 'edit' => EditCarouselImage::route('/{record}/edit'),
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
