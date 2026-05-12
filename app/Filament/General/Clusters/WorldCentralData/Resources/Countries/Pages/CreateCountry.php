<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Countries\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Countries\CountryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCountry extends CreateRecord
{
    protected static string $resource = CountryResource::class;
}
