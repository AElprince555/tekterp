<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\CountryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCountry extends ViewRecord
{
    protected static string $resource = CountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
