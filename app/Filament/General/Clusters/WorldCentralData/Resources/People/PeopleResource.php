<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\People;

use App\Filament\General\Clusters\WorldCentralData\Resources\People\Pages\CreatePeople;
use App\Filament\General\Clusters\WorldCentralData\Resources\People\Pages\EditPeople;
use App\Filament\General\Clusters\WorldCentralData\Resources\People\Pages\ListPeople;
use App\Filament\General\Clusters\WorldCentralData\Resources\People\Pages\ViewPeople;
use App\Filament\General\Clusters\WorldCentralData\Resources\People\Schemas\PeopleForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\People\Tables\PeopleTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use App\Models\General\World\People;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PeopleResource extends Resource
{
    protected static ?string $model = People::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Schema $schema): Schema
    {
        return PeopleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeopleTable::configure($table);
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
            'index' => ListPeople::route('/'),
            'create' => CreatePeople::route('/create'),
            'view'=> ViewPeople::route('/{record}'),
            'edit' => EditPeople::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
