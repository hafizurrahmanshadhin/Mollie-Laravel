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
        Schema::table('users', function (Blueprint $table) {
                $table->enum('subscription_status', ['active', 'cancelled', 'expired', 'trial', 'non_renewing','paused'])->nullable()->after('token_expire_at');
                $table->timestamp('subscription_start_date')->nullable()->after('subscription_status');
                $table->timestamp('subscription_end_date')->nullable()->after('subscription_start_date');
                $table->string('product_id')->nullable()->after('subscription_end_date'); // Product ID of the subscription
                $table->timestamp('last_event_at')->nullable()->after('product_id'); // Timestamp of the last subscription event
                $table->boolean('is_premium')->default(false)->after('last_event_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('subscription_status');
            $table->dropColumn('subscription_start_date');
            $table->dropColumn('subscription_end_date');
            $table->dropColumn('product_id');
            $table->dropColumn('last_event_at');
            $table->dropColumn('is_premium');
        });
    }
};
