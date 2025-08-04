<?php

namespace Database\Seeders;

use App\Models\Posisi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PosisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Posisi::create(['nama' => 'CB (Center Back)']);
        Posisi::create(['nama' => 'CF (Center Forward)']);
        Posisi::create(['nama' => 'CM (Center Midfielder)']);
        Posisi::create(['nama' => 'DM (Deffensive Midfielder)']);
        Posisi::create(['nama' => 'GK (Goal Keeper)']);
        Posisi::create(['nama' => 'LW (Left Wing)']);
        Posisi::create(['nama' => 'DMF (Deffensive Wing Midfielder)']);
        Posisi::create(['nama' => 'RWM (Right Wing Midfielder)']);
        Posisi::create(['nama' => 'LWM (Left Wing Midfielder)']);
        Posisi::create(['nama' => 'AMF (Attacking Midfielder)']);
        Posisi::create(['nama' => 'CMF (Center Midfielder)']);
        Posisi::create(['nama' => 'MDF (Midfielder)']);
        Posisi::create(['nama' => 'RW (Right Wing)']);
        Posisi::create(['nama' => 'RWM (Right Wing Midfielder)']);
        Posisi::create(['nama' => 'SS (Second Striker)']);
        Posisi::create(['nama' => 'SW (Sweeper)']);
        Posisi::create(['nama' => 'WF (Wing Forward)']);
    }
}
