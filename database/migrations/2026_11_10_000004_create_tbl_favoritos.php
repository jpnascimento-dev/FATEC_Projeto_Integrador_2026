<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_favoritos', function (Blueprint $table) {
            $table->id('id_favorito');
            $table->foreignId('id_usuario')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('id_produto')
                ->constrained('tbl_produtos', 'id_produto')
                ->cascadeOnDelete();
            $table->timestamps();

            // Evita favoritar o mesmo produto duas vezes
            $table->unique(['id_usuario', 'id_produto']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_favoritos');
    }
};
