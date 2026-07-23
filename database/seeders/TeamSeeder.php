<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Seed company team members.
     */
    public function run(): void
    {
        $teams = [
            ['name' => 'Hendra Kusuma',     'position' => 'Founder & CEO',          'order' => 1],
            ['name' => 'Rina Sari Dewi',    'position' => 'Head of Design',         'order' => 2],
            ['name' => 'Agus Prabowo',      'position' => 'Production Manager',     'order' => 3],
            ['name' => 'Dian Fitriani',     'position' => 'Marketing Manager',      'order' => 4],
            ['name' => 'Bambang Sugiarto',  'position' => 'Head of Workshop',       'order' => 5],
            ['name' => 'Maya Anggraeni',    'position' => 'Customer Relations',     'order' => 6],
        ];

        foreach ($teams as $team) {
            Team::updateOrCreate(['name' => $team['name']], $team);
        }
    }
}
