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
        Schema::table('your_details', function (Blueprint $table) {
            $table->unsignedBigInteger('grievance_details_id')->after('country')->nullable();
            $table->foreign('grievance_details_id')->references('id')->on('grievance_details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('your_details', function (Blueprint $table) {
            $table->dropColumn('grievance_details_id');
        });
    }
};
