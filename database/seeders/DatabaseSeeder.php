<?php

namespace Database\Seeders;

use App\Models\User;
use App\UseCase\AdminPerfil;
use App\UseCase\AdminTipo;
use App\UseCase\AdminUsuario;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $usuario = new AdminUsuario();
        $usuario->CrearUsuario(1234,'Messi','7123456', 'ejemplo@gmail.com',1,1,1,1,'2002-02-12','M');

        $admin= new AdminTipo();
        $admin->CrearAdmin(1234,'na','na');
        $admin->CrearNutricionista(1234,'na');
        $admin->CrearCliente(1234,'premium','2002-02-02','2060-02-02');
        $admin->CrearInstructor(1234,'na');

        $perfil = new AdminPerfil();
        $perfil->CrearPerfil('A','A','1234',1234,1234);
        $perfil->CrearPerfil('C','A','1234',1234,1234);
        $perfil->CrearPerfil('I','A','1234',1234,1234);
        $perfil->CrearPerfil('N','A','1234',1234,1234);
    }
}
