<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Voyage;

class VoyageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    Voyage::insert([
        [
            'code_voyage'   => 'ALB001',
            'heureDepart'   => '08:00:00',
            'villeDepart'   => 'Tanger',
            'heureDarrivee' => '10:10:00',
            'villeDarrivee' => 'Rabat',
            'prixVoyage'    => 170.00,
        ],
        [
            'code_voyage'   => 'ALB002',
            'heureDepart'   => '14:30:00',
            'villeDepart'   => 'Rabat',
            'heureDarrivee' => '15:45:00',
            'villeDarrivee' => 'Casablanca',
            'prixVoyage'    => 90.00,
        ],
        [
            'code_voyage'   => 'ALB003',
            'heureDepart'   => '09:00:00',
            'villeDepart'   => 'Casablanca',
            'heureDarrivee' => '12:30:00',
            'villeDarrivee' => 'Marrakech',
            'prixVoyage'    => 150.00,
        ]
    ]);
}
}
