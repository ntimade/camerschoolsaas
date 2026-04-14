<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('organization_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('requested_code')->unique();
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->string('subsystem');       // francophone | anglophone
            $table->string('sector');           // primaire | secondaire | les_deux
            $table->string('status')->default('pending'); // pending | approved | rejected
            $table->text('message')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('organization_requests');
    }
};
