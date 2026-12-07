<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Mobile Phones',       'slug' => 'mobile-phones'],
            ['name' => 'Networking Devices',   'slug' => 'networking-devices'],
            ['name' => 'Audio Devices',        'slug' => 'audio-devices'],
            ['name' => 'Smart Wearables',      'slug' => 'smart-wearables'],
            ['name' => 'Charging Accessories', 'slug' => 'charging-accessories'],
            ['name' => 'Eyewear',              'slug' => 'eyewear'],
            ['name' => 'Screen Protection',    'slug' => 'screen-protection'],
            ['name' => 'Tablets',              'slug' => 'tablets'],
            ['name' => 'Other Accessories',    'slug' => 'other-accessories'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], array_merge($cat, ['is_active' => true]));
        }
    }
}
