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
        Schema::table('case_studies', function (Blueprint $table) {
            $table->string('title')->after('id')->nullable();
            $table->unsignedInteger('image_size')->comment('In bytes')->after('image')->nullable();
            $table->string('case_study_image')->after('image_size')->nullable();
            $table->unsignedInteger('case_study_image_size')->comment('In bytes')->after('case_study_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            $table->dropColumn('title');
            $table->dropColumn('image_size');
            $table->dropColumn('case_study_image');
            $table->dropColumn('case_study_image_size');
        });
    }
};
