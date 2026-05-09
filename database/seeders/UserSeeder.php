<?php
 
namespace Database\Seeders;
 
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
 
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'user_number' => 10001,
            'name'        => 'Administrador',
            'password'    => Hash::make('admin123'),
            'role'        => 'Admin',
        ]);
 
        // Cliente de prueba
        User::create([
            'user_number' => 20001,
            'name'        => 'Cliente Demo',
            'password'    => Hash::make('cliente123'),
            'role'        => 'Usuario',
        ]);
 
        // Empleado de prueba
        User::create([
            'user_number' => 30001,
            'name'        => 'Empleado Demo',
            'password'    => Hash::make('empleado123'),
            'role'        => 'Empleado',
        ]);
    }
}
 