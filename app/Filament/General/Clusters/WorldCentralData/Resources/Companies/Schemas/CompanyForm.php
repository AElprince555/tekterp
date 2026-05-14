<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Schemas;

use App\Filament\Support\LocationPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug'),
                TextInput::make('legal_form'),
                TextInput::make('logo'),
                TextInput::make('tax_id'),
                TextInput::make('commercial_register'),
                TextInput::make('vat_id'),
                ...LocationPicker::make(),
                TextInput::make('address'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('website')
                    ->url(),
                TextInput::make('base_currency'),
                TextInput::make('settings'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
