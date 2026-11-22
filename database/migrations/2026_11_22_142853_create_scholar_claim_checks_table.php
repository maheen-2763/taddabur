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
        Schema::create('scholar_claim_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholar_id')
                ->constrained('scholars')
                ->onDelete('cascade');
            $table->text('claim');
            $table->enum('result', ['found', 'differs', 'unverified']);
            $table->string('source_ref', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholar_claim_checks');
    }
};
