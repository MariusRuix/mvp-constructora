<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->string('rfc')->nullable();
            $table->timestamps();
        });

        Schema::create('obras', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique();
            $table->string('nombre');
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->date('inicio');
            $table->date('fin_estimado')->nullable();
            $table->decimal('avance_fisico', 5, 4)->default(0);
            $table->decimal('contrato_cliente', 15, 2);
            $table->timestamps();
        });

        Schema::create('partidas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obra_id')->constrained('obras')->cascadeOnDelete();
            $table->string('proveedor');
            $table->string('tipo');
            $table->string('categoria');
            $table->string('concepto');
            $table->decimal('presupuesto', 15, 2)->default(0);
            $table->decimal('contratado', 15, 2)->default(0);
            $table->decimal('pagado', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('ordenes_cambio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obra_id')->constrained('obras')->cascadeOnDelete();
            $table->string('folio')->unique();
            $table->date('fecha');
            $table->string('solicitante');
            $table->string('concepto');
            $table->string('tipo');     // Cliente | Operativa
            $table->decimal('monto', 15, 2);
            $table->string('estatus');  // Autorizada | Pendiente | Rechazada
            $table->timestamps();
        });

        Schema::create('movimientos_cliente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('obra_id')->nullable()->constrained('obras')->nullOnDelete();
            $table->date('fecha');
            $table->string('tipo');     // Factura | Nota de crédito
            $table->string('folio');
            $table->string('descripcion');
            $table->decimal('importe', 15, 2);
            $table->decimal('iva', 15, 2);
            $table->date('fecha_pago')->nullable();
            $table->decimal('pago', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_cliente');
        Schema::dropIfExists('ordenes_cambio');
        Schema::dropIfExists('partidas');
        Schema::dropIfExists('obras');
        Schema::dropIfExists('clientes');
    }
};
