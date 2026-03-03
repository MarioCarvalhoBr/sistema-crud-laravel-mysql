<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Importa o Model de Usuário
use Illuminate\Support\Facades\Hash; // Importa a classe de Criptografia (Hash)

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Verifica se o usuário já existe para não dar erro se rodarmos o seeder duas vezes
        if (!User::where('email', 'admin@sistema.com')->first()) {
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@sistema.com',
                // A MÁGICA DA SEGURANÇA: Hash::make() criptografa a senha antes de salvar
                'password' => Hash::make('senha123'),
            ]);
        }
    }
}
