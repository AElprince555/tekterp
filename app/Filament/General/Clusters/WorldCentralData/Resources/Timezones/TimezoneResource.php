<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Timezones;

use App\Filament\General\Clusters\WorldCentralData\Resources\Timezones\Pages\CreateTimezone;
use App\Filament\General\Clusters\WorldCentralData\Resources\Timezones\Pages\EditTimezone;
use App\Filament\General\Clusters\WorldCentralData\Resources\Timezones\Pages\ListTimezones;
use App\Filament\General\Clusters\WorldCentralData\Resources\Timezones\Schemas\TimezoneForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\Timezones\Tables\TimezonesTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Nnjeim\World\Models\Timezone;

class TimezoneResource extends Resource
{
    protected static ?string $model = Timezone::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return TimezoneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TimezonesTable::configure($table);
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
            'index' => ListTimezones::route('/'),
            'create' => CreateTimezone::route('/create'),
            'edit' => EditTimezone::route('/{record}/edit'),
        ];
    }
}
