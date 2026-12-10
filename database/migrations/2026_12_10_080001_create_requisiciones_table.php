<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requisiciones', function (Blueprint $table) {
            $table->id();
            // Lo genera el sistema a partir del id (REQ-00001)
            $table->string('numero_requisicion', 20)->nullable()->unique();
            $table->date('fecha_solicitud');
            $table->date('fecha_entrega')->nullable();
            $table->string('solicitado_por', 100);
            $table->text('observaciones')->nullable();
            $table->string('estado', 10)->default('pendiente'); // pendiente, enviada, recibida, cancelada

            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('fecha_solicitud');
            $table->index('estado');
        });

        Schema::create('detalle_requisiciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisicion_id')->constrained('requisiciones')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->decimal('cantidad_solicitada', 10, 2);
            $table->decimal('cantidad_recibida', 10, 2)->nullable();
            $table->timestamps();

            $table->unique(['requisicion_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_requisiciones');
        Schema::dropIfExists('requisiciones');
    }
};
