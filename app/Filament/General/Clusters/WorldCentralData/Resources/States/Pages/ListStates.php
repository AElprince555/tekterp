<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\States\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\States\StateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStates extends ListRecords
{
    protected static string $resource = StateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
