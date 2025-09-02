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
            $table->string('S_name');
            $table->string('S_email')->nullable();
            $table->string('parcel_weight')->nullable();
            $table->string('current_address')->nullable();
            $table->string('sending_address')->nullable();
            $table->string('approvedRider')->nullable();
            $table->string('declineRider')->nullable();
            $table->string('status')->default('pending');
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
