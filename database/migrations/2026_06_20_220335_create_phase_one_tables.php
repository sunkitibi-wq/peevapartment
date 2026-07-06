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
        // ── Operations & Kitchen ───────────────────────────────────────────
        
        Schema::create('gym_members', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('membership_type');
            $table->string('status')->default('Active');
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pool_visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('guest_name');
            $table->string('room_number')->nullable();
            $table->timestamp('entry_time')->nullable();
            $table->timestamp('exit_time')->nullable();
            $table->timestamps();
        });

        Schema::create('restaurant_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('room_number')->nullable();
            $table->string('table_number')->nullable();
            $table->json('items')->nullable();
            $table->string('status')->default('Pending');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('fb_menu_status', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('item_id');
            $table->string('status')->default('Available');
            $table->timestamps();
        });

        // ── Finance & Settings ─────────────────────────────────────────────

        Schema::create('finance_ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('month');
            $table->decimal('revenue', 15, 2)->default(0);
            $table->decimal('expense', 15, 2)->default(0);
            $table->decimal('profit', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('key');
            $table->text('value')->nullable();
            $table->timestamps();
            
            $table->unique(['tenant_id', 'key']);
        });

        // ── Communications ──────────────────────────────────────────────────

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->timestamp('date')->nullable();
            $table->string('author')->nullable();
            $table->json('likes')->nullable();
            $table->timestamps();
        });

        Schema::create('community_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->string('authorName');
            $table->string('authorEmail')->nullable();
            $table->timestamp('date')->nullable();
            $table->json('likes')->nullable();
            $table->json('comments')->nullable();
            $table->timestamps();
        });

        Schema::create('helpdesk_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('guestName');
            $table->string('guestEmail')->nullable();
            $table->string('subject');
            $table->string('category')->nullable();
            $table->string('status')->default('Open');
            $table->timestamp('date')->nullable();
            $table->json('messages')->nullable();
            $table->timestamps();
        });

        Schema::create('comm_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('type');
            $table->text('message');
            $table->string('targetEmail')->nullable();
            $table->boolean('isAdmin')->default(false);
            $table->boolean('read')->default(false);
            $table->timestamp('date')->nullable();
            $table->string('relatedId')->nullable();
            $table->timestamps();
        });

        // ── HR & Staff ──────────────────────────────────────────────────────

        Schema::create('staff_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('role');
            $table->string('phone')->nullable();
            $table->string('password_hash')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('staff_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->json('permissions')->nullable();
            $table->timestamps();
        });

        Schema::create('login_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('email')->nullable();
            $table->string('role')->nullable();
            $table->string('status')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamp('logged_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_logs');
        Schema::dropIfExists('staff_roles');
        Schema::dropIfExists('staff_accounts');
        Schema::dropIfExists('comm_notifications');
        Schema::dropIfExists('helpdesk_tickets');
        Schema::dropIfExists('community_posts');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('finance_ledger');
        Schema::dropIfExists('fb_menu_status');
        Schema::dropIfExists('restaurant_orders');
        Schema::dropIfExists('pool_visitors');
        Schema::dropIfExists('gym_members');
    }
};
