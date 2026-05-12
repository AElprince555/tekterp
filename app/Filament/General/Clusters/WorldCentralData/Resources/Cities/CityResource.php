<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Cities;

use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Pages\CreateCity;
use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Pages\EditCity;
use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Pages\ListCities;
use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Pages\ViewCity;
use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Schemas\CityForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Tables\CitiesTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Nnjeim\World\Models\City;

class CityResource extends Resource
{
    protected static ?string $model = City::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return CityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CitiesTable::configure($table);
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
            'index' => ListCities::route('/'),
            'create' => CreateCity::route('/create'),
            'view' => ViewCity::route('/{record}'),
            'edit' => EditCity::route('/{record}/edit'),
        ];
    }
}
