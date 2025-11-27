<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandsSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Milo', 'logo_url' => null, 'website_url' => 'https://www.nestle.com.gh/brands/milo', 'description' => 'Popular chocolate malt drink'],
            ['name' => 'Golden Penny', 'logo_url' => null, 'website_url' => 'https://www.goldenpenny.com.gh', 'description' => 'Flour and pasta products'],
            ['name' => 'Blue Band', 'logo_url' => null, 'website_url' => 'https://www.unilever.com/brands/blue-band', 'description' => 'Margarine and spreads'],
            ['name' => 'Fan Milk', 'logo_url' => null, 'website_url' => 'https://www.fanmilkghana.com', 'description' => 'Dairy and ice cream products'],
            ['name' => 'Kasapreko', 'logo_url' => null, 'website_url' => 'https://www.kasapreko.com', 'description' => 'Beverages and spirits'],
            ['name' => 'Gino', 'logo_url' => null, 'website_url' => null, 'description' => 'Beverages'],
            ['name' => 'Tropical', 'logo_url' => null, 'website_url' => null, 'description' => 'Juices and drinks'],
            ['name' => 'Joyco', 'logo_url' => null, 'website_url' => null, 'description' => 'Snacks and beverages'],
            ['name' => 'Unilever Ghana', 'logo_url' => null, 'website_url' => 'https://www.unileverghana.com', 'description' => 'Household and personal care products'],
            ['name' => 'PZ Cussons', 'logo_url' => null, 'website_url' => 'https://www.pzcussonsghana.com', 'description' => 'Personal care and household'],
            ['name' => 'Kasapreko Premium', 'logo_url' => null, 'website_url' => 'https://www.kasapreko.com', 'description' => 'Premium beverages'],
            ['name' => 'Alomo Bitters', 'logo_url' => null, 'website_url' => 'https://www.kasapreko.com', 'description' => 'Herbal alcoholic drink'],
            ['name' => 'Maltina', 'logo_url' => null, 'website_url' => null, 'description' => 'Non-alcoholic malt drink'],
            ['name' => 'Royal Salt', 'logo_url' => null, 'website_url' => null, 'description' => 'Cooking salt'],
            ['name' => 'Blue Skies', 'logo_url' => null, 'website_url' => 'https://www.blueskies.com', 'description' => 'Fresh fruit products'],
            ['name' => 'Nido', 'logo_url' => null, 'website_url' => 'https://www.nestle.com.gh', 'description' => 'Powdered milk'],
            ['name' => 'Coca-Cola Bottling', 'logo_url' => null, 'website_url' => 'https://www.coca-cola.com.gh', 'description' => 'Soft drinks'],
            ['name' => 'Nestlé Ghana', 'logo_url' => null, 'website_url' => 'https://www.nestle.com.gh', 'description' => 'Food and beverage products'],
            ['name' => 'Kasapreko Beer', 'logo_url' => null, 'website_url' => 'https://www.kasapreko.com', 'description' => 'Beer and alcoholic drinks'],
            ['name' => 'Unibrew', 'logo_url' => null, 'website_url' => null, 'description' => 'Beverages'],
            ['name' => 'Texaco', 'logo_url' => null, 'website_url' => null, 'description' => 'Fuel and oil products'],
            ['name' => 'Ghana Oil Company (GOIL)', 'logo_url' => null, 'website_url' => 'https://www.goilghana.com', 'description' => 'Fuel and lubricants'],
            ['name' => 'Fan Yogo', 'logo_url' => null, 'website_url' => 'https://www.fanmilkghana.com', 'description' => 'Yogurt and dairy products'],
        ];

        Brand::insert($brands);
    }
}
