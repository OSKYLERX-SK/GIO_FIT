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
        //
        Schema::create('ANTECEDENTES_CLINICOS', function (Blueprint $table){
            $table->id('ID');
            $table->date('Fecha');
            $table->text('Historial_medico');
            $table->text('Observaciones');
            $table->text('Recomendaciones');
            $table->integer('ClienteID');
            $table->integer('NutricionistaID');
            $table->foreign('ClienteID')->references('ID')->on('CLIENTE')->onUpdate('cascade');
            $table->foreign('NutricionistaID')->references('ID')->on('NUTRICIONISTA')->onUpdate('cascade');
        });

        Schema::create('RUTINA', function (Blueprint $table){
            $table->id('ID');
            $table->string('Nombre', 20);
            $table->string('Descripcion', 255);
        });

        Schema::create('EJERCICIOS', function (Blueprint $table){
            $table->id('ID');
            $table->string('Nombre', 30);
            $table->string('Descripcion', 255);
            
        });

        Schema::create('DETALLE_RUTINA', function (Blueprint $table){
            $table->id('ID');
            $table->string('Dia',9);
            $table->string('Repeticiones',2);
            $table->string('Serie',2);
            $table->string('Peso',5);
            $table->integer('RutinaID');
            $table->integer('EjerciciosID');
            $table->foreign('RutinaID')->references('ID')->on('RUTINA')->onUpdate('cascade');
            $table->foreign('EjerciciosID')->references('ID')->on('EJERCICIOS')->onUpdate('cascade');
        });

        Schema::create('SALA', function (Blueprint $table){
            $table->id('ID');
            $table->string('Descripcion',100);
            $table->integer('Capacidad');
        });

        Schema::create('DISCIPLINA', function (Blueprint $table){
            $table->bigIncrements('ID')->startingValue(2001);
            $table->string('Nombre',20);
            $table->integer('SalaID');
            $table->foreign('SalaID')->references('ID')->on('SALA')->onUpdate('cascade');
        });

        Schema::create('GRUPO', function (Blueprint $table){
            $table->bigIncrements('ID')->startingValue(1004);
            $table->string('Nombre',2);
            $table->integer('DisciplinaID',2);
            $table->integer('InstructorID',2);
            $table->foreign('DisciplinaID')->references('ID')->on('DISCIPLINA')->onUpdate('cascade');
            $table->foreign('InstructorID')->references('ID')->on('INSTRUCTOR')->onUpdate('cascade');
        });

        Schema::create('HORARIO', function (Blueprint $table){
            $table->id('ID');
            $table->string('Dia', 9);
            $table->time('Hora_Inicial');
            $table->time('Hora_Final');
            $table->integer('GrupoID');
            $table->foreign('GrupoID')->references('ID')->on('GRUPO')->onUpdate('cascade');
        });

        Schema::create('RESERVA', function (Blueprint $table){
            $table->id('ID');
            $table->date('Fecha');
            $table->string('Estado', 1);
            $table->integer('ClienteID');
            $table->integer('GrupoID');
            $table->integer('ComprobanteMemID');
            $table->foreign('ClienteID')->references('ID')->on('CLIENTE')->onUpdate('cascade');
            $table->foreign('GrupoID')->references('ID')->on('GRUPO')->onUpdate('cascade');
            $table->foreign('ComprobanteMemID')->references('ID')->on('COMPROBANTE_MEM')->onUpdate('cascade');
        });

        Schema::create('CLIENTE_SEGUIMIENTO', function(Blueprint $table){
            $table->id('ID');
            $table->date('Fecha');
            $table->decimal('Peso');
            $table->decimal('Altura');
            $table->decimal('IMC');
            $table->decimal('GC');
            $table->decimal('MM');
            $table->integer('ClienteID');
            $table->integer('InstructorID');
            $table->integer('RutinaID');
            $table->foreign('ClienteID')->references('ID')->on('CLIENTE')->onUpdate('cascade');
            $table->foreign('InstructorID')->references('ID')->on('INSTRUCTOR')->onUpdate('cascade');
            $table->foreign('RutinaID')->references('ID')->on('RUTINA')->onUpdate('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
