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
    Schema::create('factura_productos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('factura_id')->constrained('facturas')->cascadeOnDelete();
        $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
        $table->integer('cantidad');
        $table->decimal('precio_und', 10, 2);
        $table->decimal('total', 10, 2);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factura_productos');
    }
};
