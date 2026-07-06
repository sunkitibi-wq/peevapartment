<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crypto_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('pos_terminal_id')->nullable();
            $table->uuid('payment_id')->nullable();
            $table->decimal('fiat_amount', 12, 2);
            $table->string('fiat_currency', 3);
            $table->decimal('crypto_amount', 18, 8)->nullable();
            $table->string('crypto_currency', 10)->nullable();
            $table->decimal('conversion_rate', 18, 8)->nullable();
            $table->decimal('conversion_fee', 12, 2)->nullable();
            $table->string('destination_wallet')->nullable();
            $table->string('blockchain_tx_hash')->nullable();
            $table->string('blockchain_status')->nullable();
            $table->string('oracle_tx_ref')->nullable();
            $table->string('status')->default('initiated');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('pos_terminal_id')->references('id')->on('pos_terminals')->onDelete('set null');
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crypto_transactions');
    }
};
