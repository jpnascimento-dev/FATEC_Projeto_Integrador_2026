<?php

namespace Database\Seeders;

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
        // Administradora (use para acessar /admin/produtos/create)
        User::firstOrNew(['email' => 'admin@fairyteacher.test'])
            ->forceFill([
                'name' => 'Valdnea (Admin)',
                'password' => 'password',
                'role' => 'admin',
                'email_verified_at' => now(),
            ])->save();

        // Cliente de teste
        User::firstOrNew(['email' => 'cliente@fairyteacher.test'])
            ->forceFill([
                'name' => 'Cliente Teste',
                'password' => 'password',
                'role' => 'cliente',
                'email_verified_at' => now(),
            ])->save();

        $this->call([
            CategoriaSeeder::class,
            ProdutoSeeder::class,
        ]);
    }
}
