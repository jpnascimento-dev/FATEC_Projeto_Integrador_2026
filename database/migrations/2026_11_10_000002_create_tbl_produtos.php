<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_produtos', function (Blueprint $table) {
            $table->id('id_produto');
            $table->foreignId('id_categoria')
                ->nullable()
                ->constrained('tbl_categorias', 'id_categoria')
                ->nullOnDelete();
            $table->string('titulo');
            $table->text('descricao')->nullable();
            $table->decimal('preco', 10, 2);
            $table->string('imagem_capa')->nullable();
            $table->timestamp('data_liberacao')->nullable();
            $table->enum('status', ['rascunho', 'publicado', 'arquivado'])->default('rascunho');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_produtos');
    }
};
