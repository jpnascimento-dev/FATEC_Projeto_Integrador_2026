<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Seeder;

/**
 * Produtos de exemplo (P1 - low ticket) só para testar a tela de Shopping.
 * Os textos e preços são fictícios.
 */
class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        $categoria = fn (string $nome) => Categoria::where('nome', $nome)->value('id_categoria');

        $produtos = [
            [
                'titulo' => 'Pack Copa - Atividades em Inglês',
                'descricao' => 'Atividades pedagógicas temáticas da Copa para a educação infantil.',
                'preco' => 19.90,
                'categoria' => 'Datas Comemorativas',
                'status' => Produto::STATUS_PUBLICADO,
            ],
            [
                'titulo' => 'Aulão: Inglês Lúdico na Educação Infantil',
                'descricao' => 'Mini curso com ideias práticas para aplicar já na próxima aula.',
                'preco' => 27.00,
                'categoria' => 'Aulões',
                'status' => Produto::STATUS_PUBLICADO,
            ],
            [
                'titulo' => 'Workshop Fairy Fluente',
                'descricao' => 'Workshop completo para professoras de inglês do ensino infantil.',
                'preco' => 47.00,
                'categoria' => 'Workshops',
                'status' => Produto::STATUS_PUBLICADO,
            ],
            [
                'titulo' => 'Modelos Editáveis de Atividades',
                'descricao' => 'Templates editáveis para montar suas próprias atividades.',
                'preco' => 24.90,
                'categoria' => 'Modelos Editáveis',
                'status' => Produto::STATUS_PUBLICADO,
            ],
            [
                'titulo' => 'Produto em rascunho (não aparece na loja)',
                'descricao' => 'Serve para testar o filtro por status.',
                'preco' => 9.90,
                'categoria' => 'Aulões',
                'status' => Produto::STATUS_RASCUNHO,
            ],
        ];

        foreach ($produtos as $p) {
            Produto::updateOrCreate(
                ['titulo' => $p['titulo']],
                [
                    'id_categoria' => $categoria($p['categoria']),
                    'descricao' => $p['descricao'],
                    'preco' => $p['preco'],
                    'status' => $p['status'],
                ]
            );
        }
    }
}
