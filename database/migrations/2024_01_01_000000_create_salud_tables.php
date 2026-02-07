<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Departamentos
        Schema::create('departamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->timestamps();
        });

        // 2. Municipios
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('departamento_id')->constrained('departamentos')->cascadeOnDelete();
            $table->timestamps();
        });

        // 3. Tipos Documento
        Schema::create('tipos_documento', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->timestamps();
        });

        // 4. Genero
        Schema::create('genero', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->timestamps();
        });

        // 5. Pacientes
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre1', 50);
            $table->string('nombre2', 50)->nullable();
            $table->string('apellido1', 50);
            $table->string('apellido2', 50)->nullable();
            $table->foreignId('tipo_documento_id')->constrained('tipos_documento');
            $table->string('numero_documento', 20)->unique();
            $table->foreignId('genero_id')->constrained('genero');
            $table->foreignId('departamento_id')->constrained('departamentos');
            $table->foreignId('municipio_id')->constrained('municipios');
            $table->string('correo', 100)->unique();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
        Schema::dropIfExists('genero');
        Schema::dropIfExists('tipos_documento');
        Schema::dropIfExists('municipios');
        Schema::dropIfExists('departamentos');
    }
};
