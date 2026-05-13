<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\People\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PeopleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name'),
                TextInput::make('short_name'),
                TextInput::make('national_id'),
                TextInput::make('passport'),
                TextInput::make('nationality'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('address'),
                Select::make('country_id')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->optionsLimit(10),

                Select::make('state_id')
                    ->relationship('state', 'name')
                    ->searchable()
                    ->optionsLimit(10),

                Select::make('city_id')
                    ->relationship('city', 'name')
                    ->searchable()
                    ->optionsLimit(10),

                TextInput::make('job_title'),
                TextInput::make('department'),
                TextInput::make('company_name'),
                TextInput::make('bank_name'),
                TextInput::make('iban'),
                Select::make('user_related_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->optionsLimit(10),
            ]);
    }
}
