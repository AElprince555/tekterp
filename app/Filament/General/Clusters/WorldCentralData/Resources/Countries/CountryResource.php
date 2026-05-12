<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Countries;

use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Pages\CreateCountry;
use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Pages\EditCountry;
use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Pages\ListCountries;
use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Pages\ViewCountry;
use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\RelationManagers\StatesRelationManager;
use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Schemas\CountryForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Tables\CountriesTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Nnjeim\World\Models\Country;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return CountryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CountriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            StatesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCountries::route('/'),
            'create' => CreateCountry::route('/create'),
            'view' => ViewCountry::route('/{record}'),
            'edit' => EditCountry::route('/{record}/edit'),
        ];
    }
}
