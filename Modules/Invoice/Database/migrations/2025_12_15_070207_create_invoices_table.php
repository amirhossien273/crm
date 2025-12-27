<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->unsignedBigInteger('src_id')->nullable();
            $table->string('src_type')->nullable();
            $table->string('invoice_number')->unique();
            $table->string('status')->index();

            $table->timestamp('issued_at')->nullable();
            $table->string('customer_first_name');
            $table->string('customer_last_name');
            $table->string('customer_mobile')->nullable();
            $table->string('customer_national_code')->nullable();
            $table->text('customer_address')->nullable();
            $table->enum('payment_type', ['cash', 'card', 'online'])->default('cash')->nullable();
            $table->decimal('payable_amount', 15, 2)->default(0);
            $table->decimal('total_items_amount', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
