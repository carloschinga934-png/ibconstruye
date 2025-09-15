<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contactos_ibconstruye', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('telefono', 9);
            $table->enum('tipo_cliente', ['natural', 'empresa']);
            $table->string('empresa')->nullable();
            $table->string('origen')->default('web'); // 'chatbot_constructor', 'botman_constructor', 'formulario_web'
            $table->timestamps();
            
            // Índices para optimizar consultas
            $table->index(['tipo_cliente']);
            $table->index(['origen']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contactos_ibconstruye');
    }
};