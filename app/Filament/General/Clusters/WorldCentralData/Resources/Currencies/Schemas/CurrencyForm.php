<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CurrencyForm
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
                TextInput::make('name')
                    ->required(),
                TextInput::make('code')
                    ->required(),
                TextInput::make('precision')
                    ->required()
                    ->numeric()
                    ->default(2),
                TextInput::make('symbol')
                    ->required(),
                TextInput::make('symbol_native')
                    ->required(),
                TextInput::make('symbol_first')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('decimal_mark')
                    ->required()
                    ->default('.'),
                TextInput::make('thousands_separator')
                    ->required()
                    ->default(','),
            ]);
    }
}
