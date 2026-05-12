<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_id')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->optionsLimit(10)
                    ->required(),
                Select::make('state_id')
                    ->relationship('state', 'name')
                    ->searchable()
                    ->optionsLimit(10)
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('country_code')
                    ->required(),
            ]);
    }
}
