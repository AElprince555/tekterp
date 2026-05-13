<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\People\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\People\PeopleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPeople extends ViewRecord
{
    protected static string $resource = PeopleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            DeleteAction::make(),
        ];
    }
}
