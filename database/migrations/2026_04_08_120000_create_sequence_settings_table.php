<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sequence_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('education_level_id');
            $table->string('academic_year', 9); // ex: 2025-2026
            $table->unsignedTinyInteger('sequences_count')->default(6); // nombre de séquences par année
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('cascade');
            $table->foreign('education_level_id')->references('id')->on('education_levels')->onDelete('cascade');

            // Un seul paramétrage par niveau + année
            $table->unique(['organization_id', 'education_level_id', 'academic_year'], 'seq_settings_org_level_year_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sequence_settings');
    }
};
