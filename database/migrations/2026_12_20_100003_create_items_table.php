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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('summary', 255)->nullable();
            $table->text('description');
            // Field khusus domain PAD: mitra atau instansi pemilik proyek
            $table->string('partner_name', 120);
            $table->string('academic_year', 20)->default('2026/2027');
            $table->string('team_name', 100)->nullable();
            $table->string('repository_url', 255)->nullable();
            $table->string('thumbnail', 255)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
