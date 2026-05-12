<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Currencies\CurrencyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCurrency extends CreateRecord
{
    protected static string $resource = CurrencyResource::class;
}
