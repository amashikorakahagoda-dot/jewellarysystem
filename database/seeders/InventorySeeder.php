<?php
// database/seeders/InventorySeeder.php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        // Create sample inventory items from your HTML
        $sampleItems = [
            [
                'sku' => 'GN-0034',
                'name' => 'Diamond Ring 1ct',
                'category' => 'Rings',
                'stock' => 8,
                'price' => 2499.00,
                'supplier' => 'Diamond Suppliers Inc.',
                'status' => 'active'
            ],
            [
                'sku' => 'GN-0035',
                'name' => 'Gold Necklace 18K',
                'category' => 'Necklaces',
                'stock' => 12,
                'price' => 869.00,
                'supplier' => 'Gold & Silver Co.',
                'status' => 'active'
            ],
            [
                'sku' => 'SE-0342',
                'name' => 'Sapphire Earrings',
                'category' => 'Earrings',
                'stock' => 5,
                'price' => 1250.00,
                'supplier' => 'Gem Traders Ltd.',
                'status' => 'active'
            ],
            [
                'sku' => 'PB-0456',
                'name' => 'Pearl Bracelet',
                'category' => 'Bracelets',
                'stock' => 3,
                'price' => 860.00,
                'supplier' => 'Ocean Gems Inc.',
                'status' => 'active'
            ],
            [
                'sku' => 'SW-0507',
                'name' => 'Silver Watch',
                'category' => 'Watches',
                'stock' => 7,
                'price' => 1000.00,
                'supplier' => 'Timepiece Masters',
                'status' => 'active'
            ],
            [
                'sku' => 'RP-0670',
                'name' => 'Ruby Pendant',
                'category' => 'Pendants',
                'stock' => 2,
                'price' => 1800.00,
                'supplier' => 'Gem Traders Ltd.',
                'status' => 'active'
            ],
            [
                'sku' => 'EB-0799',
                'name' => 'Emerald Bracelet',
                'category' => 'Bracelets',
                'stock' => 1,
                'price' => 2200.00,
                'supplier' => 'Gem Traders Ltd.',
                'status' => 'active'
            ]
        ];

        foreach ($sampleItems as $item) {
            InventoryItem::create($item);
        }

        // Create additional random items
        InventoryItem::factory(20)->create();
        InventoryItem::factory(5)->lowStock()->create();
        InventoryItem::factory(3)->outOfStock()->create();
        InventoryItem::factory(5)->highValue()->create();
    }
}