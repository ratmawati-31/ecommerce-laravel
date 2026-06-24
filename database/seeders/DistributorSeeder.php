<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distributor;

class DistributorSeeder extends Seeder
{
    public function run(): void
    {
        Distributor::create([
            'name' => 'PT Sumber Makmur',
            'address' => 'Jl. Merdeka No. 10',
            'email' => 'sumbermakmur@example.com',
        ]);

        Distributor::create([
            'name' => 'CV Jaya Abadi',
            'address' => 'Jl. Sudirman No. 25',
            'email' => 'jayaabadi@example.com',
        ]);
    }
}
