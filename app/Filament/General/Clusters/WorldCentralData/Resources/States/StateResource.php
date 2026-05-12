<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\States;

use App\Filament\General\Clusters\WorldCentralData\Resources\States\Pages\CreateState;
use App\Filament\General\Clusters\WorldCentralData\Resources\States\Pages\EditState;
use App\Filament\General\Clusters\WorldCentralData\Resources\States\Pages\ListStates;
use App\Filament\General\Clusters\WorldCentralData\Resources\States\Pages\ViewState;
use App\Filament\General\Clusters\WorldCentralData\Resources\States\RelationManagers\CitiesRelationManager;
use App\Filament\General\Clusters\WorldCentralData\Resources\States\Schemas\StateForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\States\Tables\StatesTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Nnjeim\World\Models\State;

class StateResource extends Resource
{
    protected static ?string $model = State::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return StateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CitiesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStates::route('/'),
            'create' => CreateState::route('/create'),
            'view' => ViewState::route('/{record}'),
            'edit' => EditState::route('/{record}/edit'),
        ];
    }
}
