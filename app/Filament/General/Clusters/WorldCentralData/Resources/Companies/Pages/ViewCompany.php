<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\CompanyResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCompany extends ViewRecord
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            DeleteAction::make()
        ];
    }
}
