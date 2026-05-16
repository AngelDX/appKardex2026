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
        Schema::create('kardex_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movement_detail_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('document_number', 50);
            $table->string('type', 20); // entry, exit
            $table->string('subtype', 50);
            
            // Entrada
            $table->decimal('entry_quantity', 12, 2)->default(0);
            $table->decimal('entry_unit_cost', 12, 2)->default(0);
            $table->decimal('entry_total', 12, 2)->default(0);
            
            // Salida
            $table->decimal('exit_quantity', 12, 2)->default(0);
            $table->decimal('exit_unit_cost', 12, 2)->default(0);
            $table->decimal('exit_total', 12, 2)->default(0);
            
            // Saldo
            $table->decimal('balance_quantity', 12, 2)->default(0);
            $table->decimal('balance_unit_cost', 12, 2)->default(0);
            $table->decimal('balance_total', 12, 2)->default(0);
            
            $table->timestamps();
            
            // Índices
            $table->index(['product_id', 'date']);
            $table->index('movement_id');
            $table->index('document_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kardex_entries');
    }
};
