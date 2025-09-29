<?php

namespace App\Filament\Admin\Resources\Pollings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PollingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('username')
                    ->default(null),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('login_type')
                    ->default(null),
                TextInput::make('avatar')
                    ->default(null),
                TextInput::make('postcode')
                    ->default(null),
                TextInput::make('municipality')
                    ->default(null),
                TextInput::make('formatted_address')
                    ->default(null),
                TextInput::make('state')
                    ->default(null),
                TextInput::make('county')
                    ->default(null),
                TextInput::make('hckey')
                    ->default(null),
                TextInput::make('city')
                    ->default(null),
                TextInput::make('country')
                    ->default(null),
                TextInput::make('lat')
                    ->numeric()
                    ->default(null),
                TextInput::make('lng')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
