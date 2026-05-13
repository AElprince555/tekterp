<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\People\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\People\PeopleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPeople extends ListRecords
{
    protected static string $resource = PeopleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
