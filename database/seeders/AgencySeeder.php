<?php

namespace Database\Seeders;

use App\Models\Agency;
use Illuminate\Database\Seeder;

class AgencySeeder extends Seeder
{
    public function run(): void
    {
        $agencies = [
            ['name' => 'Department of Agriculture',
             'abbreviation' => 'DA'],
            ['name' => 'Office of the Provincial Agriculturist',
             'abbreviation' => 'OPA'],
            ['name' => 'Local Government Unit',
             'abbreviation' => 'LGU'],
            ['name' => 'Rice Competitiveness Enhancement Fund',
             'abbreviation' => 'RCEF'],
        ];

        foreach ($agencies as $agency) {
            Agency::create($agency);
        }
    }
}