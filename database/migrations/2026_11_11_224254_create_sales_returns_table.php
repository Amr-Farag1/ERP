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
        Schema::create('sales_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->restrictOnDelete();
            $table->string('invoice_number')->unique();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('cashbox_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['return', 'exchange']);
            $table->enum('status', ['completed', 'cancelled'])->default('completed');
            $table->date('return_date');
            $table->decimal('old_items_total', 15, 2)->default(0);
            $table->decimal('new_items_total', 15, 2)->default(0);
            $table->decimal('difference', 15, 2)->default(0);
            $table->enum('settlement_type', ['cash', 'deferred', 'none'])->default('none');
            $table->decimal('settled_amount', 15, 2)->default(0);
            $table->timestamp('settled_at')->nullable();
            $table->decimal('deferred_amount', 15, 2)->default(0);
            $table->decimal('deferred_settled_amount', 15, 2)->default(0);
            $table->decimal('deducted_amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_returns');
    }
};
