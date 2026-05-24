<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbllibros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 200);
            $table->string('autor', 150);
            $table->string('editorial', 150);
            $table->string('edicion', 50);
            $table->date('fecha_lanzamiento');
            $table->string('imagen_portada')->nullable();
            $table->unsignedBigInteger('categoria_id');
            $table->foreign('categoria_id')
                  ->references('id')
                  ->on('tblcategorias')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbllibros');
    }
};
