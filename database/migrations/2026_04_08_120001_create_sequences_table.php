<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sequences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('sequence_setting_id');
            $table->unsignedTinyInteger('sequence_number'); // 1, 2, 3...
            $table->string('label', 100);                   // ex: "Séquence 1", "1er Trimestre - Séq. 1"
            $table->date('start_date')->nullable();         // début de la période
            $table->date('end_date')->nullable();           // fin de la période
            $table->boolean('is_open')->default(false);     // période ouverte pour composition
            $table->timestamp('opened_at')->nullable();     // quand elle a été ouverte
            $table->timestamp('closed_at')->nullable();     // quand elle a été fermée
            $table->timestamps();

            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('cascade');
            $table->foreign('sequence_setting_id')->references('id')->on('sequence_settings')->onDelete('cascade');

            $table->unique(['sequence_setting_id', 'sequence_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sequences');
    }
};
