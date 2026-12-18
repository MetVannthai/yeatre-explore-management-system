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
        Schema::table('invoices', function (Blueprint $table) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->string('customer_name_snapshot')->nullable()->after('customer_id');
                $table->string('customer_phone_snapshot')->nullable()->after('customer_name_snapshot');
                $table->string('customer_address_snapshot')->nullable()->after('customer_phone_snapshot');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn([
                    'customer_name_snapshot',
                    'customer_phone_snapshot',
                    'customer_address_snapshot',
                ]);
            });
        });
    }
};
