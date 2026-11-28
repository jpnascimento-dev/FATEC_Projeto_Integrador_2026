<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nome' => 'Datas Comemorativas', 'descricao' => 'Atividades para Páscoa, Natal, Copa do Mundo e outras datas.'],
            ['nome' => 'Workshops', 'descricao' => 'Workshops ao vivo ou gravados para professoras.'],
            ['nome' => 'Aulões', 'descricao' => 'Aulões e mini cursos de entrada.'],
            ['nome' => 'Modelos Editáveis', 'descricao' => 'Templates editáveis para personalizar suas aulas.'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(['nome' => $categoria['nome']], $categoria);
        }
    }
}
