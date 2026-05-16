<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario administrador
        User::factory()->create([
            'name' => 'Angel Rosendo Condori Coaquira',
            'email' => 'angel.condori@gmail.com',
            'password' => bcrypt('12345678'),
        ]);

        // Ejecutar seeders específicos
        $this->call([
            CategorySeeder::class,
            SupplierSeeder::class,
            CustomerSeeder::class,
            ProductSeeder::class,
        ]);

        $this->command->info('✅ Base de datos poblada exitosamente!');
        $this->command->info('📧 Email: angel.condori@gmail.com');
        $this->command->info('🔑 Password: 12345678');
    }
}
