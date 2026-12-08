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
        Schema::create('purchase_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained()->restrictOnDelete();
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('invoice_number')->unique();
            $table->date('return_date');
            $table->decimal('total', 15, 2);
            $table->string('status')->default('completed');
            $table->enum('settlement_type', ['deduct','cash','deferred',])->nullable();
            $table->decimal('deducted_amount', 15, 2)->default(0);
            $table->decimal('cash_refund_amount', 15, 2)->default(0);
            $table->decimal('deferred_amount', 15, 2)->default(0);
            $table->decimal('deferred_received_amount', 15, 2)->default(0);
            $table->foreignId('settlement_cashbox_id')->nullable()->constrained('cashboxes')->restrictOnDelete();
            $table->timestamp('settled_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_returns');
    }
};
