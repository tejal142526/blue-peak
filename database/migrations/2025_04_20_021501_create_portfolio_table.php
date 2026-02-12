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
        Schema::create('portfolio', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('portfolio_status')->comment('1.In Portfolio, 2.Exited')->nullable();
            $table->string('region')->nullable();
            $table->text('card_content')->nullable();
            $table->string('title')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('image_size')->comment('In bytes')->nullable();
            $table->string('detail_image')->nullable();
            $table->unsignedInteger('detail_image_size')->comment('In bytes')->nullable();
            $table->string('investment_ticket')->nullable();
            $table->date('investment_date')->nullable();
            $table->longText('overview')->nullable();
            $table->longText('footprint_content_1')->nullable();
            $table->longText('footprint_content_2')->nullable();
            $table->longText('footprint_content_3')->nullable();
            $table->string('website_url')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->boolean('has_case_study')->nullable();
            $table->unsignedBigInteger('case_study_id')->nullable();
            $table->foreign('case_study_id')->references('id')->on('case_studies');
            $table->tinyInteger('status')->default('1')->comment('1.active, 2.not active')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio');
    }
};
