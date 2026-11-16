<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_item_pedido', function (Blueprint $table) {
            $table->id('id_item_pedido');
            $table->foreignId('id_pedido')
                ->constrained('tbl_pedidos', 'id_pedido')
                ->cascadeOnDelete();
            $table->foreignId('id_produto')
                ->constrained('tbl_produtos', 'id_produto')
                ->restrictOnDelete();
            $table->decimal('preco', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_item_pedido');
    }
};
