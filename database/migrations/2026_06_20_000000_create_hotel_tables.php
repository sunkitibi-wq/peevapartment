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
        // 1. Tenants Table
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('subdomain')->unique();
            $table->string('owner_email');
            $table->string('phone')->nullable();
            $table->string('plan')->default('Trial (30 days)');
            $table->string('custom_domain')->nullable();
            $table->timestamps();
        });

        // 2. Staff Jobs Table
        Schema::create('staff_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('department');
            $table->string('priority')->default('Medium');
            $table->string('assignedTo')->default('Unassigned');
            $table->string('status')->default('Pending');
            $table->text('notes')->nullable();
            $table->string('createdBy')->default('System');
            $table->uuid('tenant_id');
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->timestamps();
        });

        // Other tables will be created in separate migrations.
        $tables = [
            'bookings', 'apartments', 'room_conditions'
        ];

        foreach ($tables as $tableName) {
            Schema::create($tableName, function (Blueprint $table) use ($tableName) {
                $table->id();
                $table->uuid('tenant_id');
                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'room_conditions', 'apartments', 'bookings', 'staff_jobs', 'tenants'
        ];

        foreach ($tables as $tableName) {
            Schema::dropIfExists($tableName);
        }
    }
};
