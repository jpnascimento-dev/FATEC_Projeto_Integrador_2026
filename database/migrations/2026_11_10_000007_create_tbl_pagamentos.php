<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pagamentos', function (Blueprint $table) {
            $table->id('id_pagamento');
            // unique() garante a relação 1:1 com o pedido
            $table->foreignId('id_pedido')
                ->unique()
                ->constrained('tbl_pedidos', 'id_pedido')
                ->cascadeOnDelete();
            $table->string('id_transacao')->nullable();
            $table->string('metodo_pagamento');
            $table->string('status');
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pagamentos');
    }
};
