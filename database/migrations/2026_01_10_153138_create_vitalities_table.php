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
        Schema::create('vitalities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->date('checkup_date');
            $table->string('temperature', 100);
            $table->string('blood_preasure_systole', 100);
            $table->string('blood_preasure_diastole', 100);
            $table->string('heart_rate', 100);
            $table->string('respiration_rate', 100);
            $table->string('body_count_weight', 100);
            $table->string('body_count_height', 100);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vitalities');
    }
};
