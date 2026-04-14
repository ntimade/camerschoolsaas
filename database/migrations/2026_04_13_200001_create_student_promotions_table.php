<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_promotions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('sequence_setting_id'); // l'année scolaire concernée
            $table->string('academic_year', 9);                 // ex: 2025-2026
            $table->decimal('avg_trim1', 5, 2)->nullable();     // moyenne trimestre 1
            $table->decimal('avg_trim2', 5, 2)->nullable();     // moyenne trimestre 2
            $table->decimal('avg_trim3', 5, 2)->nullable();     // moyenne trimestre 3
            $table->decimal('avg_annual', 5, 2)->nullable();    // moyenne annuelle
            $table->string('decision', 20)->default('pending'); // admis | redoublant | exclus | pending
            $table->text('note')->nullable();                    // remarque du directeur
            $table->boolean('is_transferred')->default(false);  // a été transféré au niveau sup
            $table->unsignedBigInteger('new_classroom_id')->nullable(); // classe cible après transfert
            $table->timestamps();

            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('sequence_setting_id')->references('id')->on('sequence_settings')->onDelete('cascade');
            $table->foreign('new_classroom_id')->references('id')->on('classrooms')->onDelete('set null');

            $table->unique(['student_id', 'sequence_setting_id'], 'promo_student_setting_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_promotions');
    }
};
