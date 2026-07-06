<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Device Registrations ────────────────────────────────────────
        Schema::create('user_devices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('platform');
            $table->string('device_id');
            $table->string('device_name')->nullable();
            $table->text('push_token')->nullable();
            $table->timestamp('push_token_expires_at')->nullable();
            $table->text('biometric_key')->nullable();
            $table->boolean('is_trusted')->default(false);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'device_id']);
            $table->index('push_token');
        });

        // ── 2. Biometric Challenges ────────────────────────────────────────
        Schema::create('biometric_challenges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('device_id');
            $table->text('challenge');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        // ── 3. Digital Keys ─────────────────────────────────────────────────
        Schema::create('digital_keys', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->string('room_number');
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->text('key_data')->nullable();
            $table->timestamps();

            $table->index(['booking_id', 'is_active']);
        });

        // ── 4. Digital Key Access Logs ──────────────────────────────────────
        Schema::create('digital_key_access_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('digital_key_id')->constrained('digital_keys')->onDelete('cascade');
            $table->timestamp('timestamp')->useCurrent();
            $table->string('method');
            $table->boolean('granted');
            $table->text('reason')->nullable();
            $table->string('device_id')->nullable();
        });

        // ── 5. Push Notifications Log ───────────────────────────────────────
        Schema::create('push_notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('user_type');
            $table->string('type');
            $table->string('title');
            $table->text('body');
            $table->json('data')->nullable();
            $table->boolean('read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'user_type']);
            $table->index(['user_id', 'read']);
        });

        // ── 6. Notification Preferences ─────────────────────────────────────
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('user_type');
            $table->boolean('push_enabled')->default(true);
            $table->boolean('email_enabled')->default(true);
            $table->boolean('sms_enabled')->default(false);
            $table->time('quiet_hours_start')->nullable();
            $table->time('quiet_hours_end')->nullable();
            $table->json('preferences')->default('{}');
            $table->timestamps();

            $table->unique(['user_id', 'user_type']);
        });

        // ── 7. Facility Bookings ────────────────────────────────────────────
        Schema::create('facility_bookings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('guest_id')->constrained('users');
            $table->uuid('facility_id');
            $table->string('facility_type');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('number_of_guests')->default(1);
            $table->string('status')->default('Confirmed');
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->timestamps();
        });

        // ── 8. Staff Shifts ─────────────────────────────────────────────────
        Schema::create('staff_shifts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('staff_id')->constrained('staff_accounts')->onDelete('cascade');
            $table->date('date');
            $table->string('shift_type');
            $table->time('start_time');
            $table->time('end_time');
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->string('assigned_zone')->nullable();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->timestamps();

            $table->index(['staff_id', 'date']);
        });

        // ── 9. Housekeeping Tasks ───────────────────────────────────────────
        Schema::create('housekeeping_tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('assigned_to')->nullable()->constrained('staff_accounts');
            $table->foreignId('assigned_by')->nullable()->constrained('staff_accounts');
            $table->string('room_number');
            $table->string('block');
            $table->string('task_type');
            $table->string('priority')->default('Medium');
            $table->string('status')->default('Pending');
            $table->date('scheduled_date');
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('staff_accounts');
            $table->text('notes')->nullable();
            $table->json('before_photos')->default('[]');
            $table->json('after_photos')->default('[]');
            $table->json('supplies_used')->default('[]');
            $table->string('condition_before')->nullable();
            $table->string('condition_after')->nullable();
            $table->boolean('guest_in_room')->default(false);
            $table->boolean('do_not_disturb')->default(false);
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->timestamps();

            $table->index(['assigned_to', 'scheduled_date']);
            $table->index('status');
        });

        // ── 10. Maintenance Requests ────────────────────────────────────────
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('reported_by')->constrained('staff_accounts');
            $table->foreignId('assigned_to')->nullable()->constrained('staff_accounts');
            $table->string('room_number')->nullable();
            $table->string('public_area')->nullable();
            $table->string('category');
            $table->text('description');
            $table->string('priority')->default('Medium');
            $table->string('status')->default('Reported');
            $table->json('before_photos')->default('[]');
            $table->json('after_photos')->default('[]');
            $table->json('parts_used')->default('[]');
            $table->decimal('estimated_cost', 12, 2)->default(0);
            $table->decimal('actual_cost', 12, 2)->default(0);
            $table->timestamp('reported_at')->useCurrent();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->timestamps();

            $table->index(['status', 'priority']);
        });

        // ── 11. Inventory Items ─────────────────────────────────────────────
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('category');
            $table->string('sku');
            $table->string('unit');
            $table->integer('quantity')->default(0);
            $table->integer('min_threshold')->default(10);
            $table->integer('max_threshold')->default(100);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->string('location')->nullable();
            $table->timestamp('last_counted_at')->nullable();
            $table->timestamp('last_restocked_at')->nullable();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->timestamps();

            $table->index(['tenant_id', 'category']);
        });

        // ── 12. Inventory Counts ────────────────────────────────────────────
        Schema::create('inventory_counts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('item_id')->constrained('inventory_items');
            $table->foreignId('counted_by')->constrained('staff_accounts');
            $table->integer('expected_qty');
            $table->integer('actual_qty');
            $table->integer('variance');
            $table->text('notes')->nullable();
            $table->timestamp('counted_at')->useCurrent();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
        });

        // ── 13. Guest Reviews ───────────────────────────────────────────────
        Schema::create('guest_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('guest_id')->constrained('users');
            $table->foreignId('booking_id')->constrained('bookings');
            $table->integer('overall_rating');
            $table->integer('cleanliness');
            $table->integer('comfort');
            $table->integer('location');
            $table->integer('staff_rating');
            $table->integer('value');
            $table->text('comment')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->text('staff_reply')->nullable();
            $table->foreignUuid('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_reviews');
        Schema::dropIfExists('inventory_counts');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('maintenance_requests');
        Schema::dropIfExists('housekeeping_tasks');
        Schema::dropIfExists('staff_shifts');
        Schema::dropIfExists('facility_bookings');
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('push_notifications');
        Schema::dropIfExists('digital_key_access_logs');
        Schema::dropIfExists('digital_keys');
        Schema::dropIfExists('biometric_challenges');
        Schema::dropIfExists('user_devices');
    }
};
