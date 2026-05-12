<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Currencies;

use App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Pages\CreateCurrency;
use App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Pages\EditCurrency;
use App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Pages\ListCurrencies;
use App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Schemas\CurrencyForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Tables\CurrenciesTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Nnjeim\World\Models\Currency;

class CurrencyResource extends Resource
{
    protected static ?string $model = Currency::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return CurrencyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CurrenciesTable::configure($table);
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
            'index' => ListCurrencies::route('/'),
            'create' => CreateCurrency::route('/create'),
            'edit' => EditCurrency::route('/{record}/edit'),
        ];
    }
}
