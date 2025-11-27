<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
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
            Stat::make('Brands', number_format(Brand::count())),
            Stat::make('Categories', number_format(Category::count())),
            Stat::make('Products', number_format(Product::count())),
            
     
        ];
    }
}
