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
    Schema::create('supervisors', function (Blueprint $table) {
        $table->id();
        $table->string('full_name', 30); // 3–30 chars
        $table->string('affiliation');   // Current Affiliation
        $table->string('email')->unique(); // Valid Email
        $table->string('expertise');     // Store as comma separated (AI, DS, etc.)
        $table->integer('publications'); // Number of publications
        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supervisors');
    }
};
