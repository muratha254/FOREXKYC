<?php

use Illuminate\Database\Seeder;
use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currencies = [
            [
                'name' => 'Kenyan Shilling',
                'country' => 'Kenya',
                'code' => 'KES',
                'order' => 1,
                'user_id' => 1,
            ],
            [
                'name' => 'US Dollar',
                'country' => 'United States',
                'code' => 'USD',
                'order' => 2,
                'user_id' => 1,
            ],
            [
                'name' => 'Euro',
                'country' => 'European Union',
                'code' => 'EUR',
                'order' => 3,
                'user_id' => 1,
            ],
            [
                'name' => 'British Pound',
                'country' => 'United Kingdom',
                'code' => 'GBP',
                'order' => 4,
                'user_id' => 1,
            ],
            [
                'name' => 'Japanese Yen',
                'country' => 'Japan',
                'code' => 'JPY',
                'order' => 5,
                'user_id' => 1,
            ],
            [
                'name' => 'South African Rand',
                'country' => 'South Africa',
                'code' => 'ZAR',
                'order' => 6,
                'user_id' => 1,
            ],
            [
                'name' => 'Ugandan Shilling',
                'country' => 'Uganda',
                'code' => 'UGX',
                'order' => 7,
                'user_id' => 1,
            ],
            [
                'name' => 'Tanzanian Shilling',
                'country' => 'Tanzania',
                'code' => 'TZS',
                'order' => 8,
                'user_id' => 1,
            ],
        ];

        foreach ($currencies as $currency) {
            Currency::create($currency);
        }
    }
}



