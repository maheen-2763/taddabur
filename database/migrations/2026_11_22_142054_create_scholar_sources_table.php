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
        Schema::create('scholar_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholar_id')
                ->constrained('scholars')
                ->onDelete('cascade');
            $table->string('title', 200);
            $table->string('author', 150)->nullable();
            $table->string('details', 255)->nullable();
            $table->enum('status', ['pending', 'reviewed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholar_sources');
    }
};
