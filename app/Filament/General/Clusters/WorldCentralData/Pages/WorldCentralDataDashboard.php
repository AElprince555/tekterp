<?php

namespace App\Filament\General\Clusters\WorldCentralData\Pages;

use App\Filament\General\Clusters\WorldCentralData\Widgets\WorldCentralDataStatsWidget;
use App\Filament\General\Clusters\WorldCentralData\WorldCentralDataCluster;
use Filament\Pages\Dashboard as BaseDashboard;

class WorldCentralDataDashboard extends BaseDashboard
{
    protected static ?string $cluster = WorldCentralDataCluster::class;

    protected static ?string $title = 'World Data Dashboard';

    protected static string $routePath = '/dashboard';

    protected static ?int $navigationSort = -10;

    public function getWidgets(): array
    {
        return [
            WorldCentralDataStatsWidget::class,
        ];
    }
}
