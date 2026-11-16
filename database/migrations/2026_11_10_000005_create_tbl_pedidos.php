<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pedidos', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->foreignId('id_usuario')
                ->constrained('users')
                ->restrictOnDelete();
            $table->decimal('valor_total', 10, 2);
            $table->enum('status', ['pendente', 'pago', 'cancelado', 'reembolsado'])->default('pendente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pedidos');
    }
};
