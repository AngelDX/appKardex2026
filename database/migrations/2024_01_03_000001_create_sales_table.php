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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 50)->unique(); // Serie y correlativo
            $table->enum('document_type', ['BOLETA', 'FACTURA', 'NOTA_VENTA']); // Tipo de comprobante
            $table->date('sale_date'); // Fecha de emisión
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->enum('payment_method', ['EFECTIVO', 'TARJETA', 'TRANSFERENCIA', 'YAPE', 'PLIN'])->default('EFECTIVO');
            $table->enum('status', ['PENDIENTE', 'PAGADO', 'ANULADO'])->default('PENDIENTE');
            
            // Montos
            $table->decimal('subtotal', 12, 2)->default(0); // Base imponible
            $table->decimal('igv', 12, 2)->default(0); // 18% del subtotal
            $table->decimal('total', 12, 2)->default(0); // Subtotal + IGV
            
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            
            // Índices
            $table->index(['document_type', 'document_number']);
            $table->index(['sale_date', 'status']);
            $table->index('customer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
