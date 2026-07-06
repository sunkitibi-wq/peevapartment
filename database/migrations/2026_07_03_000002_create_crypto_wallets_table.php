<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crypto_wallets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->string('wallet_address');
            $table->string('chain');
            $table->string('label');
            $table->decimal('daily_limit_usd', 12, 2)->default(50000.00);
            $table->string('status')->default('active');
            $table->timestamps();

            $table->unique(['tenant_id', 'wallet_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crypto_wallets');
    }
};
