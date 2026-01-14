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
        Schema::create('medicine_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('medicine_id');
            $table->uuid('data_id');
            $table->unsignedInteger('data_unit_price');
            $table->date('data_start_date_value');
            $table->string('data_start_date_formatted', 100);
            $table->date('data_end_date_value')->nullable();
            $table->string('data_end_date_formatted', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicine_prices');
    }
};
