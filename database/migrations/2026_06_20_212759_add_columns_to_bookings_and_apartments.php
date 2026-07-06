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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('guestName')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('roomType')->nullable();
            $table->date('checkIn')->nullable();
            $table->date('checkOut')->nullable();
            $table->string('status')->default('Pending');
            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('amountPaid', 10, 2)->default(0);
            $table->string('paymentStatus')->nullable();
            $table->unsignedBigInteger('roomId')->nullable();
            $table->string('roomNumber')->nullable();
            $table->integer('numberOfGuests')->nullable();
            $table->text('specialRequests')->nullable();
            $table->string('source')->nullable();
            $table->boolean('isLocked')->default(false);
            $table->text('paystackRef')->nullable();
            $table->string('paymentMethod')->nullable();
            $table->string('paymentRef')->nullable();
            $table->decimal('checkoutPaid', 10, 2)->default(0);
        });

        Schema::table('apartments', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->string('type')->nullable();
            $table->integer('capacity')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('Available');
            $table->json('amenities')->nullable();
            $table->string('imageUrl')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'guestName', 'email', 'phone', 'roomType', 'checkIn', 'checkOut', 
                'status', 'amount', 'amountPaid', 'paymentStatus', 'roomId', 
                'roomNumber', 'numberOfGuests', 'specialRequests', 'source', 'isLocked',
                'paystackRef', 'paymentMethod', 'paymentRef', 'checkoutPaid'
            ]);
        });

        Schema::table('apartments', function (Blueprint $table) {
            $table->dropColumn([
                'name', 'type', 'capacity', 'price', 'description', 'status', 'amenities', 'imageUrl'
            ]);
        });
    }
};
