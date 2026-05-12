<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Timezones\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Timezones\TimezoneResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTimezone extends CreateRecord
{
    protected static string $resource = TimezoneResource::class;
}
