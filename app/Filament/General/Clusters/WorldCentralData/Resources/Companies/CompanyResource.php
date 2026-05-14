<?php

namespace App\Filament\General\Clusters\WorldCentralData\Resources\Companies;

use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Pages\CreateCompany;
use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Pages\EditCompany;
use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Pages\ListCompanies;
use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Pages\ViewCompany;
use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\RelationManagers\PeoplesRelationManager;
use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Schemas\CompanyForm;
use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Schemas\CompanyInfolist;
use App\Filament\General\Clusters\WorldCentralData\Resources\Companies\Tables\CompaniesTable;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use App\Models\General\World\Company;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $recordTitleAttribute = 'slug';

    public static function form(Schema $schema): Schema
    {
        return CompanyForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CompanyInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompaniesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PeoplesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompanies::route('/'),
            'create' => CreateCompany::route('/create'),
            'view' => ViewCompany::route('/{record}'),
            'edit' => EditCompany::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
