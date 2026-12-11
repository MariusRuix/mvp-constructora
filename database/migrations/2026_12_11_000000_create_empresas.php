<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->string('razon_social')->nullable();
            $table->string('rfc')->nullable();
            $table->string('domicilio')->nullable();
            $table->timestamps();
        });

        // Nullable porque SQLite no agrega columnas NOT NULL con llave foránea; el importador siempre la llena en obras.
        Schema::table('obras', fn (Blueprint $table) => $table->foreignId('empresa_id')->nullable()->constrained('empresas'));
        Schema::table('clientes', fn (Blueprint $table) => $table->foreignId('empresa_id')->nullable()->constrained('empresas'));
    }

    public function down(): void
    {
        Schema::table('clientes', fn (Blueprint $table) => $table->dropConstrainedForeignId('empresa_id'));
        Schema::table('obras', fn (Blueprint $table) => $table->dropConstrainedForeignId('empresa_id'));
        Schema::dropIfExists('empresas');
    }
};
