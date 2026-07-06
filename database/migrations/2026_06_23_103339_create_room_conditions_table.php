<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('room_conditions', function (Blueprint $table) {
            $table->string('room_number')->nullable();
            $table->string('condition')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('last_inspected_at')->nullable();
        });
    }

    public function down(): void {
        Schema::table('room_conditions', function (Blueprint $table) {
            $table->dropColumn(['room_number', 'condition', 'notes', 'last_inspected_at']);
        });
    }
};
