<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
    $table->id();
    $table->string('nome');
    $table->string('slug')->unique();
    $table->decimal('preco', 8, 2);
    $table->string('tamanho');
    $table->string('cor');
    $table->integer('stock')->default(0);
    $table->text('descricao');
    $table->string('imagem')->nullable();
    $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};