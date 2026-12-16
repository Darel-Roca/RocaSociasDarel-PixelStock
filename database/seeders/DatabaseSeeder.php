<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producte;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'darel',
            'email' => 'e.drocas@ies-sabadell.cat',
            'password' => 'super3'
        ]);

        $this->call(CategoriaSeeder::class);
        Producte::factory(30)->create();
    }
}
