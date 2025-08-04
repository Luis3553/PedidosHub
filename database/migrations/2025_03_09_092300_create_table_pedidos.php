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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id')->references('id')->on('usuarios')->onDelete('cascade');
            $table->integer('metodo_pago_id')->references('id')->on('metodos_pago')->onDelete('cascade');
            $table->integer('cantidad');
            $table->timestamp('fecha');
            $table->decimal('total', 10, 2);
            $table->string('estado')->enum('pendiente', 'facturado', 'cancelado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
