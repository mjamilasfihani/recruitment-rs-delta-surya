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
        Schema::create('rs_delta_surya_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->timestamp('valid_until')->nullable();
            $table->string('token_type');
            $table->unsignedInteger('expires_in');
            $table->text('access_token');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rs_delta_surya_access_tokens');
    }
};
