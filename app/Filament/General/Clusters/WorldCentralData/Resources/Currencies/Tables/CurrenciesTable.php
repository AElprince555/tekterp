<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CurrenciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('country.name')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('code')
                    ->searchable(),
                TextColumn::make('precision')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('symbol')
                    ->searchable(),
                TextColumn::make('symbol_native')
                    ->searchable(),
                TextColumn::make('symbol_first')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('decimal_mark')
                    ->searchable(),
                TextColumn::make('thousands_separator')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
