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
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('header_data')->nullable();
            $table->string('image')->nullable();
            $table->longText('content')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->boolean('is_inclusivity')->default(0)->nullable();
            $table->string('inclusivity_sdg')->nullable();
            $table->longText('inclusivity_content')->nullable();
            $table->boolean('is_resilience')->default(0)->nullable();
            $table->string('resilience_sdg')->nullable();
            $table->longText('resilience_content')->nullable();
            $table->boolean('is_climate_change')->default(0)->nullable();
            $table->string('climate_sdg')->nullable();
            $table->longText('climage_change_content')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1.active, 2.not active')->nullable();
            $table->string('website_link')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
