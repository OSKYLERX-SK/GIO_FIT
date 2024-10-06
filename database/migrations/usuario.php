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
        Schema::create('USUARIO', function(Blueprint $table){
            $table->integer('ID')->primary();
            $table->string('Nombre',40)->nullable();
            $table->string('Telefono',8)->nullable();
            $table->string('Correo',40)->nullable();
            $table->string('Tipo',1)->nullable();
        });

        Schema::create('ADMINISTRATIVO', function(Blueprint $table){
            $table->integer('ID')->primary();
            $table->string('Cargo', 20);
            $table->string('Turno', 6);
            $table->foreign('ID')->references('ID')->on('USUARIO')->onUpdate('cascade');
        });

        Schema::create('CLIENTE', function(Blueprint $table){
            $table->integer('ID')->primary();
            $table->date('Fecha_de_nacimiento');
            $table->string('Sexo',1);
            $table->foreign('ID')->references('ID')->on('USUARIO')->onUpdate('cascade');
        });

        Schema::create('INSTRUCTOR', function(Blueprint $table){
            $table->integer('ID')->primary();
            $table->string('Especialidad', 25);
            $table->foreign('ID')->references('ID')->on('USUARIO')->onUpdate('cascade');
        });

        Schema::create('NUTRICIONISTA', function(Blueprint $table){
            $table->integer('ID')->primary();
            $table->string('Horario_atencion', 50);
            $table->foreign('ID')->references('ID')->on('USUARIO')->onUpdate('cascade');
        });

        Schema::create('PERFIL', function(Blueprint $table){
            $table->id('ID')->primary(); //autoincrement
            $table->string('Estado',1); 
            $table->string('Contrasena', 15);
            $table->integer('UsuarioID');
            $table->integer('AdminID');

            $table->foreign('UsuarioID')->references('ID')->on('USUARIO')->onUpdate('cascade');
            $table->foreign('AdminID')->references('ID')->on('ADMIN')->onUpdate('cascade');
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
