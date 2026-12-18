<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->date('invoice_date');
            $table->date('trip_date');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_percent', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->decimal('deposit', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2);
            $table->enum('status', ['unpaid', 'partial', 'paid', 'cancelled'])
                ->default('unpaid');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['invoice_date', 'status']);
            $table->index('trip_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
