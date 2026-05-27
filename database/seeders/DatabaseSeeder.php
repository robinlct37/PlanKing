<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@planking.com'], [
            'name' => 'Pierre LANIRAY',
            'first_name' => 'Pierre',
            'last_name' => 'LANIRAY',
            'password' => bcrypt('robinhood'),
        ]);

        $employees = [
            ['first_name' => 'François-Xavier', 'last_name' => 'de Vaujany',  'email' => 'francois-xavier.devaujany@wavestone.com'],
            ['first_name' => 'Emma',            'last_name' => 'Achi',         'email' => 'emma.achi@wavestone.com'],
            ['first_name' => 'Juliette',        'last_name' => 'Lassiaille',   'email' => 'juliette.lassiaille@wavestone.com'],
        ];

        foreach ($employees as $emp) {
            Employee::updateOrCreate(['email' => $emp['email']], $emp);
        }

        $rooms = [
            ['name' => 'Salle Rivoli',    'capacity' => 10, 'location' => 'Étage 3'],
            ['name' => 'Salle Vendôme',   'capacity' => 6,  'location' => 'Étage 3'],
            ['name' => 'Salle Louvre',    'capacity' => 20, 'location' => 'Étage 4'],
            ['name' => 'Salle Bonaparte', 'capacity' => 4,  'location' => 'Étage 2'],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(['name' => $room['name']], $room);
        }
    }
}
