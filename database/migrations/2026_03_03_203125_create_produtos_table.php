<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            // CHAVE ESTRANGEIRA (O vínculo com o Cliente)
            $table->foreignId('cliente_id')
                ->constrained('clientes') // Diz ao MySQL que este ID deve existir na tabela 'clientes'
                ->onDelete('cascade');    // Se o cliente for apagado, apaga os produtos dele junto

            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->decimal('preco', 10, 2); // Campo numérico para valores financeiros (ex: 99999999.99)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
