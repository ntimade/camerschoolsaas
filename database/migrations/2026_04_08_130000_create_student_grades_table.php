<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('sequence_id');   // la séquence ouverte
            $table->unsignedBigInteger('student_id');    // l'élève
            $table->unsignedBigInteger('subject_id');    // la matière
            $table->unsignedBigInteger('classroom_id');  // la classe
            $table->decimal('note', 5, 2)->nullable();   // note (peut être NULL = absent)
            $table->boolean('absent')->default(false);   // absent à la composition
            $table->text('comment')->nullable();          // observation éventuelle
            $table->unsignedBigInteger('entered_by')->nullable(); // utilisateur qui a saisi
            $table->timestamps();

            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('cascade');
            $table->foreign('sequence_id')->references('id')->on('sequences')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('classroom_id')->references('id')->on('classrooms')->onDelete('cascade');

            // Un seul enregistrement note par élève + matière + séquence
            $table->unique(['sequence_id', 'student_id', 'subject_id'], 'grade_seq_student_subject_unique');

            $table->index(['sequence_id', 'classroom_id']);
            $table->index(['student_id', 'sequence_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
