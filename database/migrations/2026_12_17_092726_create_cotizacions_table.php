<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizacions', function (Blueprint $table) {
            $table->id();
            $table->string('fecha_evento');
            $table->string('nombre');
            $table->string('correo');
            $table->string('telefono', 40);
            $table->string('invitados', 20);
            $table->string('tiempo_extra')->nullable();
            $table->string('extras')->nullable();
            $table->text('notas')->nullable();
            $table->string('disponibilidad')->nullable();
            $table->string('estado')->default('en_progreso');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizacions');
    }
};
