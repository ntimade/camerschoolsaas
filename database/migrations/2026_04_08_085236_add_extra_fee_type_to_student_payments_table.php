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
        // Modifier payment_type enum pour ajouter 'extra'
        // MySQL ne supporte pas ALTER COLUMN enum directement — on drop et recrée
        DB::statement("ALTER TABLE student_payments MODIFY payment_type ENUM('inscription','pension','extra') NOT NULL");

        Schema::table('student_payments', function (Blueprint $table) {
            $table->foreignId('extra_fee_type_id')
                ->nullable()
                ->after('pension_tranche_id')
                ->constrained('extra_fee_types')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('student_payments', function (Blueprint $table) {
            $table->dropForeign(['extra_fee_type_id']);
            $table->dropColumn('extra_fee_type_id');
        });
        DB::statement("ALTER TABLE student_payments MODIFY payment_type ENUM('inscription','pension') NOT NULL");
    }
};
