<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cierres_caja', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique(); // un solo cierre por día
            $table->string('responsable', 100);
            $table->decimal('fondo_inicial', 12, 2);

            // Se llenan al cerrar; mientras está abierto se calculan en vivo.
            $table->decimal('total_efectivo', 12, 2)->nullable();
            $table->decimal('total_transferencias', 12, 2)->nullable(); // solo referencia
            $table->decimal('efectivo_esperado', 12, 2)->nullable();
            $table->decimal('efectivo_contado', 12, 2)->nullable();
            $table->decimal('diferencia', 12, 2)->nullable();

            $table->text('observaciones')->nullable();
            $table->string('estado', 10)->default('abierto'); // abierto, cerrado
            $table->dateTime('fecha_cierre')->nullable();

            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cierres_caja');
    }
};
