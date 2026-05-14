<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\CompanyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompanies extends ListRecords
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
