<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            // Lo genera el sistema a partir del id (FAC-000001)
            $table->string('numero_factura', 20)->nullable()->unique();
            $table->dateTime('fecha');
            $table->string('cliente', 150)->default('Consumidor final');
            $table->string('metodo_pago', 15); // efectivo, transferencia
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);
            $table->string('estado', 10)->default('emitida'); // emitida, anulada
            $table->dateTime('fecha_anulacion')->nullable();

            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('fecha');
            $table->index('estado');
            $table->index('metodo_pago');
        });

        Schema::create('detalle_facturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('factura_id')->constrained('facturas')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();

            $table->unique(['factura_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_facturas');
        Schema::dropIfExists('facturas');
    }
};
