<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Companies\RelationManagers;

use App\Filament\General\Clusters\WorldCentralData\Resources\People\PeopleResource;
use Filament\Actions\AssociateAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PeoplesRelationManager extends RelationManager
{
    protected static string $relationship = 'peoples';

    protected static ?string $relatedResource = PeopleResource::class;

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name'),
                TextColumn::make('job_title'),
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make()
            ])
            ->recordActions([
                    EditAction::make(),
                    DissociateAction::make()
                ]
            );

    }
}
