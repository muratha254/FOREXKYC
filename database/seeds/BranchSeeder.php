<?php

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $branches = [
            [
                'name' => 'Junction Forex - Nairobi Main',
                'location' => 'Nairobi CBD, Kenya',
                'tel' => '+254700000001',
                'email' => 'nairobi@junctionforex.co.ke',
                'opening_hours' => 'Mon-Fri: 8:00AM-6:00PM, Sat: 9:00AM-4:00PM',
                'local' => 1,
            ],
            [
                'name' => 'Junction Forex - Mombasa',
                'location' => 'Mombasa, Kenya',
                'tel' => '+254700000002',
                'email' => 'mombasa@junctionforex.co.ke',
                'opening_hours' => 'Mon-Fri: 8:00AM-6:00PM, Sat: 9:00AM-4:00PM',
                'local' => 1,
            ],
            [
                'name' => 'Junction Forex - Kisumu',
                'location' => 'Kisumu, Kenya',
                'tel' => '+254700000003',
                'email' => 'kisumu@junctionforex.co.ke',
                'opening_hours' => 'Mon-Fri: 8:00AM-6:00PM, Sat: 9:00AM-4:00PM',
                'local' => 1,
            ],
            [
                'name' => 'Junction Forex - Nakuru',
                'location' => 'Nakuru, Kenya',
                'tel' => '+254700000004',
                'email' => 'nakuru@junctionforex.co.ke',
                'opening_hours' => 'Mon-Fri: 8:00AM-6:00PM, Sat: 9:00AM-4:00PM',
                'local' => 1,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}



