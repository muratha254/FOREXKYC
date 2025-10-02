<?php

use Illuminate\Database\Seeder;
use App\Models\TransferProvider;

class TransferProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $providers = [
            [
                'name' => 'M-Pesa',
                'description' => 'Mobile money transfer service by Safaricom',
                'phone' => '+254722000000',
                'email' => 'support@safaricom.co.ke',
            ],
            [
                'name' => 'Airtel Money',
                'description' => 'Mobile money transfer service by Airtel',
                'phone' => '+254731000000',
                'email' => 'support@airtel.co.ke',
            ],
            [
                'name' => 'Equity Bank',
                'description' => 'Bank transfer service',
                'phone' => '+254763000000',
                'email' => 'support@equitybank.co.ke',
            ],
            [
                'name' => 'KCB Bank',
                'description' => 'Kenya Commercial Bank transfer service',
                'phone' => '+254711000000',
                'email' => 'support@kcb.co.ke',
            ],
            [
                'name' => 'Western Union',
                'description' => 'International money transfer service',
                'phone' => '+254700000100',
                'email' => 'support@westernunion.com',
            ],
            [
                'name' => 'MoneyGram',
                'description' => 'International money transfer service',
                'phone' => '+254700000200',
                'email' => 'support@moneygram.com',
            ],
        ];

        foreach ($providers as $provider) {
            TransferProvider::create($provider);
        }
    }
}



