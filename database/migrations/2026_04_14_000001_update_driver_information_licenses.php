<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('driver_information', function (Blueprint $table) {
            $table->dropColumn('license');
        });

        Schema::table('driver_information', function (Blueprint $table) {
            $table->json('licenses')->after('user_id');
            $table->string('license_number')->nullable()->after('licenses');
            $table->date('license_expiry_date')->nullable()->after('license_number');
        });
    }

    public function down(): void
    {
        Schema::table('driver_information', function (Blueprint $table) {
            $table->dropColumn(['licenses', 'license_number', 'license_expiry_date']);
        });

        Schema::table('driver_information', function (Blueprint $table) {
            $table->enum('license', ['C', 'D']);
        });
    }
};
