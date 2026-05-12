<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Countries\RelationManagers;

use App\Filament\General\Clusters\WorldCentralData\Resources\States\Schemas\StateForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\States\Tables\StatesTable;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class StatesRelationManager extends RelationManager
{
    protected static string $relationship = 'states';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return StateForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return StatesTable::configure($table)
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
