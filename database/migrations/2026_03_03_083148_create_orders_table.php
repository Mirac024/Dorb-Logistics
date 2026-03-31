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
        Schema::create('orders', function (Blueprint $table) {
             $table->id();
            $table->datetime('delivery_date');
            $table->integer('amount');
            $table->foreignId('company_address_id')->constrained('company_addresses')->onDelete('cascade');
            $table->integer('quantity');   // ← toevoegen
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->integer('travel_distance');
            $table->double('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
