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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            $table->string('street');
            $table->string('house_number');
            $table->string('house_number_suffix')->nullable();
            $table->string('postal_code');
            $table->string('city');
            $table->string('province')->nullable();
            $table->string('country', 2);

            $table->timestamps();

            $table->index('postal_code');
            $table->index('city');
            $table->index('country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
