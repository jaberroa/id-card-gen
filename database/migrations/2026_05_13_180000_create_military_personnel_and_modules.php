<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('apellido');
            $table->string('nombre');
            $table->string('grado')->nullable();
            $table->string('unidad')->nullable();
            $table->date('fecha_ingreso')->nullable();
            $table->string('estado', 32)->default('activo');
            $table->timestamps();
        });

        Schema::create('ascensos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->string('grado_anterior')->nullable();
            $table->string('grado_nuevo');
            $table->string('numero_orden')->nullable();
            $table->date('fecha');
            $table->text('notas')->nullable();
            $table->timestamps();
        });

        Schema::create('funciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->string('denominacion');
            $table->date('fecha_desde');
            $table->date('fecha_hasta')->nullable();
            $table->string('unidad')->nullable();
            $table->string('documento_respaldo')->nullable();
            $table->timestamps();
        });

        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->string('nombre_curso');
            $table->string('institucion')->nullable();
            $table->unsignedSmallInteger('carga_horaria')->nullable();
            $table->date('fecha_finalizacion')->nullable();
            $table->string('calificacion')->nullable();
            $table->string('numero_certificado')->nullable();
            $table->timestamps();
        });

        Schema::create('licencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->string('tipo');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->string('autoridad')->nullable();
            $table->text('motivo_resumido')->nullable();
            $table->timestamps();
        });

        Schema::create('meritos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->text('descripcion');
            $table->date('fecha');
            $table->string('numero_acto')->nullable();
            $table->string('categoria')->nullable();
            $table->timestamps();
        });

        Schema::create('castigos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->string('tipo');
            $table->date('fecha');
            $table->string('numero_acto')->nullable();
            $table->text('descripcion');
            $table->unsignedSmallInteger('dias_arresto')->nullable();
            $table->timestamps();
        });

        Schema::create('reintegros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->date('fecha_reintegro');
            $table->string('unidad_asignada')->nullable();
            $table->string('referencia_licencia')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('familiares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->string('parentesco');
            $table->string('apellido');
            $table->string('nombre');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('telefono')->nullable();
            $table->string('domicilio')->nullable();
            $table->boolean('es_contacto_emergencia')->default(false);
            $table->timestamps();
        });

        Schema::create('direcciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained('personal')->cascadeOnDelete();
            $table->string('tipo');
            $table->string('calle');
            $table->string('localidad')->nullable();
            $table->string('provincia')->nullable();
            $table->string('codigo_postal')->nullable();
            $table->date('vigente_desde')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direcciones');
        Schema::dropIfExists('familiares');
        Schema::dropIfExists('reintegros');
        Schema::dropIfExists('castigos');
        Schema::dropIfExists('meritos');
        Schema::dropIfExists('licencias');
        Schema::dropIfExists('cursos');
        Schema::dropIfExists('funciones');
        Schema::dropIfExists('ascensos');
        Schema::dropIfExists('personal');
    }
};
