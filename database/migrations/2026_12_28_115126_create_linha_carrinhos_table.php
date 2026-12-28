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
        Schema::create('linha_carrinhos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrinho_id')->constrained('carrinhos')->cascadeOnDelete();
            $table->foreignId('prato_id')->nullable()->constrained('pratos')->restrictOnDelete();
            $table->foreignId('pack_id')->nullable()->constrained('packs')->restrictOnDelete();
            $table->unsignedInteger('quantidade')->default(1);
            $table->decimal('preco_unitario', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('linha_carrinhos');
    }
};
