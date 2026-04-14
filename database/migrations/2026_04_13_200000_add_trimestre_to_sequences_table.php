<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sequences', function (Blueprint $table) {
            // 0 = non assigné, 1 = Trimestre 1, 2 = Trimestre 2, 3 = Trimestre 3
            $table->unsignedTinyInteger('trimestre')->default(0)->after('sequence_number');
        });
    }

    public function down(): void
    {
        Schema::table('sequences', function (Blueprint $table) {
            $table->dropColumn('trimestre');
        });
    }
};
