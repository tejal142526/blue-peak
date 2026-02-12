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
        Schema::create('grievance_details', function (Blueprint $table) {
            $table->id();
            $table->string('investment_project')->nullable();
            $table->string('involved_companies')->nullable();
            $table->string('location')->nullable();
            $table->string('affected_people')->nullable();
            $table->longText('situation_detail')->nullable();
            $table->longText('actions')->nullable();
            $table->string('resolve_problem')->nullable();
            $table->text('attachments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grievance_details');
    }
};
