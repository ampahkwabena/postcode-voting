<?php

namespace App\Filament\Admin\Resources\CarouselImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CarouselImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')
                    ->required()
                    ->default(null),
                TextInput::make('description')
                    ->required()
                    ->default(null),
                FileUpload::make('image')
                    ->image()
                    ->required()
                    ->columnSpan(2),
            ]);
    }
}
