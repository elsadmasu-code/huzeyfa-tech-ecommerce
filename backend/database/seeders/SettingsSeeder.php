<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'store_name',      'value' => 'Huzeyfa Tech',              'group' => 'general'],
            ['key' => 'store_email',     'value' => 'info@huzeyfatech.com',       'group' => 'general'],
            ['key' => 'store_phone',     'value' => '+251900000000',              'group' => 'general'],
            ['key' => 'store_address',   'value' => 'Addis Ababa, Ethiopia',      'group' => 'general'],
            ['key' => 'whatsapp_number', 'value' => '+251900000000',              'group' => 'contact'],
            ['key' => 'currency',        'value' => 'ETB',                        'group' => 'general'],
            ['key' => 'currency_symbol', 'value' => 'ETB',                        'group' => 'general'],
            ['key' => 'delivery_fee',    'value' => '50',                         'group' => 'shipping'],
            ['key' => 'free_delivery_threshold', 'value' => '500',               'group' => 'shipping'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}
