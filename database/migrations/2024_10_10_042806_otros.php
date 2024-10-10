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
        Schema::create('PROMOCIONES', function (Blueprint $table){
            $table->bigInteger('ID', true)->primary();
            $table->string('Nombre', 20);
            $table->string('Tipo', 20);
            $table->decimal('Valor');
            $table->string('Estado', 1);
            $table->date('Fecha_ini');
            $table->date('Fecha_fin');
            $table->string('Descripcion', 100);
        });

        Schema::create('MEMBRESIA', function (Blueprint $table){
            $table->bigInteger('ID', true)->primary();
            $table->string('Nombre', 40);
            $table->string('Descripcion', 100);
        });

        Schema::create('PLAN', function (Blueprint $table){
            $table->bigInteger('ID', true)->primary();
            $table->string('Nombre', 20);
            $table->integer('DuracionDias');
        });

        Schema::create('MEMBRESIA_PLAN', function (Blueprint $table){
            $table->bigInteger('ID', true)->primary();
            $table->bigInteger('MemID');
            $table->bigInteger('PlanID');
            $table->bigInteger('PromID');
            $table->decimal('Precio');
            $table->foreign('MemID')->references('ID')->on('MEMBRESIA')->onUpdate('cascade');
            $table->foreign('PlanID')->references('ID')->on('PLAN')->onUpdate('cascade');
            $table->foreign('PromID')->references('ID')->on('PROMOCIONES')->onUpdate('cascade');
        });

        Schema::create('PAGO', function (Blueprint $table){
            $table->bigInteger('ID', true)->primary();
            $table->string('Metodo_de_pago',1);
            $table->string('Nombre',40);
            $table->date('Fecha');
            $table->decimal('Monto_total');
            $table->integer('ClienteID');
            $table->integer('AdministradorID');
            $table->foreign('ClienteID')->references('ID')->on('CLIENTE')->onUpdate('cascade');
            $table->foreign('AdministradorID')->references('ID')->on('ADMINISTRATIVO')->onUpdate('cascade');
        });

        Schema::create('COMPROBANTE_MEM', function (Blueprint $table){
            $table->bigInteger('ID', true)->primary();
            $table->decimal('Monto');
            $table->integer('Cantidad');
            $table->date('Fecha_ini');
            $table->date('Fecha_fin');
            $table->bigInteger('Mem_planID');
            $table->bigInteger('PagoID');
            $table->integer('ClienteID');
            $table->foreign('Mem_planID')->references('ID')->on('MEMBRESIA_PLAN')->onUpdate('cascade');
            $table->foreign('PagoID')->references('ID')->on('PAGO')->onUpdate('cascade');
            $table->foreign('ClienteID')->references('ID')->on('CLIENTE')->onUpdate('cascade');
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
