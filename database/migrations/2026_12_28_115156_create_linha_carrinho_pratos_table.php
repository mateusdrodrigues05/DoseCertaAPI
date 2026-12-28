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
        Schema::create('linha_carrinho_pratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('linha_carrinho_id')->constrained('linha_carrinhos')->cascadeOnDelete();
            $table->foreignId('prato_id')->constrained('pratos')->restrictOnDelete();
            $table->unsignedInteger('quantidade')->default(1);
            $table->unique(['linha_carrinho_id', 'prato_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('linha_carrinho_pratos');
    }
};
