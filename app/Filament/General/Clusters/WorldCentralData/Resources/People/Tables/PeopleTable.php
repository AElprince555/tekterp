<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\People\Tables;

use App\Models\General\World\People;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class PeopleTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->searchable(),
                TextColumn::make('short_name')
                    ->searchable(),
                TextColumn::make('national_id')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('passport')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('nationality')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('address')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('country.name')
                    ->label('Country')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->url(function (People $record): ?string {
                        // If there is no related country, return null to disable the link
                        if (! $record->country) {
                            return null;
                        }

                        return route('filament.general.world-central-data.resources.countries.view', [
                            'record' => $record->country->id,
                        ]);
                    })
                    ->sortable()
                    ->searchable(),
                TextColumn::make('state.name')
                    ->label('State')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->url(function (People $record): ?string {
                        // If there is no related state, return null to disable the link
                        if (! $record->state) {
                            return null;
                        }
                        return route('filament.general.world-central-data.resources.states.view',[
                            'record' => $record->state->id,]);
                    })
                    ->numeric()
                    ->sortable(),
                TextColumn::make('city.name')
                    ->label('City')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->url(function (People $record): ?string {
                        // If there is no related city, return null to disable the link
                        if (! $record->city) {
                            return null;
                        }
                        return route('filament.general.world-central-data.resources.cities.view', [
                            'record' => $record->city->id,
                        ]);
                    })
                    ->numeric()
                    ->sortable(),
                TextColumn::make('job_title')
                    ->searchable(),
                TextColumn::make('department')
                    ->searchable(),
                TextColumn::make('company.name')
                    ->label('Company')
                    ->url(function (People $record): ?string {
                        if (! $record->company) {
                            return null;
                        }
                        return route('filament.general.world-central-data.resources.companies.view', [
                            'record' => $record->company->id,
                        ]);
                    })
                    ->searchable(),
                TextColumn::make('bank_name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('iban')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('user_related')
                    ->hidden()
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->hidden()
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->hidden()
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
