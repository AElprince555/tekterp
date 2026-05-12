<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\CrmPanelProvider;
use App\Providers\Filament\FinancePanelProvider;
use App\Providers\Filament\GeneralPanelProvider;
use App\Providers\Filament\HrPanelProvider;
use App\Providers\Filament\InventoryPanelProvider;
use App\Providers\Filament\MainPanelProvider;
use App\Providers\Filament\ProjectsPanelProvider;
use App\Providers\Filament\PurchasingPanelProvider;
use App\Providers\Filament\SalesPanelProvider;

return [
    AppServiceProvider::class,
    CrmPanelProvider::class,
    FinancePanelProvider::class,
    GeneralPanelProvider::class,
    HrPanelProvider::class,
    InventoryPanelProvider::class,
    MainPanelProvider::class,
    ProjectsPanelProvider::class,
    PurchasingPanelProvider::class,
    SalesPanelProvider::class,
];
