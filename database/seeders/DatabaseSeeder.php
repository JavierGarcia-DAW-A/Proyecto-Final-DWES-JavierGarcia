<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tipo;
use App\Models\Vacacion;
use App\Models\Foto;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'rol' => 'admin',
            'email_verified_at' => now(),
        ]);


        User::create([
            'name' => 'Advanced User',
            'email' => 'advanced@example.com',
            'password' => Hash::make('password'),
            'rol' => 'advanced',
            'email_verified_at' => now(),
        ]);


        User::create([
            'name' => 'Normal User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'rol' => 'user',
            'email_verified_at' => now(),
        ]);


        $tipos = [
            ['nombre' => 'Playa'],
            ['nombre' => 'Montaña'],
            ['nombre' => 'Ciudad'],
            ['nombre' => 'Crucero'],
        ];

        foreach ($tipos as $tipo) {
            Tipo::create($tipo);
        }


        $vacacion1 = Vacacion::create([
            'titulo' => 'Caribe Relax',
            'descripcion' => 'Disfruta de 7 días en las playas de Punta Cana con todo incluido.',
            'precio' => 1200.00,
            'tipo_id' => 1,
            'pais' => 'República Dominicana',
        ]);

        $vacacion2 = Vacacion::create([
            'titulo' => 'Alpes Suizos',
            'descripcion' => 'Aventura en la nieve y chocolate caliente.',
            'precio' => 2500.50,
            'tipo_id' => 2,
            'pais' => 'Suiza',
        ]);
        
        $vacacion3 = Vacacion::create([
            'titulo' => 'Tour por Europa',
            'descripcion' => 'Visita Francia, Italia y España en 15 días.',
            'precio' => 3000.00,
            'tipo_id' => 3,
            'pais' => 'Europa',
        ]);
    }
}
