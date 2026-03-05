<?php

namespace Database\Seeders;


use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Usuario real para luego poder acceder cuando se añada validación.
        $user = new User();
        $user->name = "Aarón Fuentes";
        $user->email = "aaron@correoejemplo.com";
        $user->password = bcrypt("12345678");
        $user->save();

        //Se llama al factory para crear 10 empleados de manera aleatoria.
        User::factory(10)->create();

    }
}
