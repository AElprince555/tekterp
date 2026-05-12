<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\States\RelationManagers;

use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Schemas\CityForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\Cities\Tables\CitiesTable;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class CitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'cities';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return CityForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return CitiesTable::configure($table)
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
