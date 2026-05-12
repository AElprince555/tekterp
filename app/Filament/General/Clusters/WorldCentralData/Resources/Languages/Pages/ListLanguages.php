<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Languages\Pages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Languages\LanguageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLanguages extends ListRecords
{
    protected static string $resource = LanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
