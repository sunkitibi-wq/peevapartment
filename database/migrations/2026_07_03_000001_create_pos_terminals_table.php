<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pos_terminals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->string('tid', 8)->unique();
            $table->string('mid', 15);
            $table->string('device_model');
            $table->string('serial_number')->nullable();
            $table->string('cert_thumbprint', 64)->nullable();
            $table->timestamp('cert_expires_at')->nullable();
            $table->string('status')->default('inactive');
            $table->timestamp('last_seen_at')->nullable();
            $table->decimal('daily_limit', 12, 2)->default(25000.00);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos_terminals');
    }
};
