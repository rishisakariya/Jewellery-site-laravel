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
        Schema::table('orders', function (Blueprint $table) {
            // Refund tracking fields
            $table->string('refund_status')->nullable()->after('payment_status'); // null, pending, processed, failed
            $table->string('razorpay_refund_id')->nullable()->after('razorpay_signature');
            $table->decimal('refund_amount', 10, 2)->nullable()->after('razorpay_refund_id');
            $table->timestamp('refund_date')->nullable()->after('refund_amount');
            $table->text('refund_notes')->nullable()->after('refund_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'refund_status',
                'razorpay_refund_id',
                'refund_amount',
                'refund_date',
                'refund_notes'
            ]);
        });
    }
};
