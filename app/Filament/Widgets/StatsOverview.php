<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Faker\Core\Color;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Users', number_format(User::count()))
            ->icon('heroicon-o-users')
            ->color('gold'),
            Stat::make('Bounce rate', '21%'),
            Stat::make('Average time on page', '3:12'),
            Stat::make('Average time on page', '3:12'),
        ];
    }
}
