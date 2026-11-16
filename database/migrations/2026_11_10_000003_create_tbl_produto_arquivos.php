<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_produto_arquivos', function (Blueprint $table) {
            $table->id('id_pro_arquivo');
            $table->foreignId('id_produto')
                ->constrained('tbl_produtos', 'id_produto')
                ->cascadeOnDelete();
            $table->string('titulo');
            $table->string('file_path');
            $table->enum('tipo', ['pdf', 'link', 'video', 'zip']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_produto_arquivos');
    }
};
