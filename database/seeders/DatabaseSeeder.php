<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cuentasStaff = [
            [
                'name' => 'Carlos Coach',
                'email' => 'coach@novagym.com',
                'password' => 'Coach1234*',
                'fk_rol' => 2, // Coach
            ],
            [
                'name' => 'Laura Recepción',
                'email' => 'recepcion@novagym.com',
                'password' => 'Recepcion1234*',
                'fk_rol' => 3, // Recepción / Admin
            ],
        ];

        foreach ($cuentasStaff as $cuenta) {
            User::updateOrCreate(
                ['email' => $cuenta['email']],
                [
                    'name' => $cuenta['name'],
                    'password' => Hash::make($cuenta['password']),
                ]
            );

            if (class_exists(Usuario::class)) {
                Usuario::updateOrCreate(
                    ['correo' => $cuenta['email']],
                    [
                        'nombre' => $cuenta['name'],
                        'FK_Id_rol' => $cuenta['fk_rol'],
                    ]
                );
            }
        }
    }
}