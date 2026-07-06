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
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('subscription_status')->default('trialing')->after('plan');
            $table->timestamp('subscription_ends_at')->nullable()->after('subscription_status');
            $table->string('paystack_customer_code')->nullable()->after('subscription_ends_at');
            $table->string('paystack_subscription_code')->nullable()->after('paystack_customer_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'subscription_status',
                'subscription_ends_at',
                'paystack_customer_code',
                'paystack_subscription_code'
            ]);
        });
    }
};
