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
            $table->foreignId('courier_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('tracking_number')->nullable()->after('status');
            $table->string('delivery_status')->default('pending')->after('tracking_number');
            $table->timestamp('shipped_at')->nullable()->after('delivery_status');
            $table->timestamp('delivered_at')->nullable()->after('shipped_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_id');
            $table->dropColumn(['tracking_number', 'delivery_status', 'shipped_at', 'delivered_at']);
        });
    }
};
