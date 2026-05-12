<?php

namespace App\Filament\General\Clusters\WorldCentralData\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Nnjeim\World\Models\City;
use Nnjeim\World\Models\Country;
use Nnjeim\World\Models\State;

class WorldCentralDataStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Countries', Country::count())
                ->description('All registered countries')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('success'),
            Stat::make('Total States', State::count())
                ->description('All registered states')
                ->descriptionIcon('heroicon-m-map')
                ->color('info'),
            Stat::make('Total Cities', City::count())
                ->description('All registered cities')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary'),
        ];
    }
}
