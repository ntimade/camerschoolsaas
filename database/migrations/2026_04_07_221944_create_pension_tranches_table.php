<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pension_tranches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_setting_id')->constrained('fee_settings')->cascadeOnDelete();
            $table->unsignedTinyInteger('tranche_number');
            $table->string('label', 100); // ex: "1ère tranche", "Tranche janvier"
            $table->decimal('percentage', 5, 2); // % du pension_total
            $table->date('due_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pension_tranches');
    }
};
