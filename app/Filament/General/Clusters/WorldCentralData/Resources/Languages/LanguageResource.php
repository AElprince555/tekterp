<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Languages;

use App\Filament\General\Clusters\WorldCentralData\Resources\Languages\Pages\CreateLanguage;
use App\Filament\General\Clusters\WorldCentralData\Resources\Languages\Pages\EditLanguage;
use App\Filament\General\Clusters\WorldCentralData\Resources\Languages\Pages\ListLanguages;
use App\Filament\General\Clusters\WorldCentralData\Resources\Languages\Schemas\LanguageForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\Languages\Tables\LanguagesTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Nnjeim\World\Models\Language;

class LanguageResource extends Resource
{
    protected static ?string $model = Language::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return LanguageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LanguagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLanguages::route('/'),
            'create' => CreateLanguage::route('/create'),
            'edit' => EditLanguage::route('/{record}/edit'),
        ];
    }
}
