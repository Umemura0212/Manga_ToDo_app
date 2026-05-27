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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects', 'id')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('name', 30);
            $table->string('gender', 30)->nullable();
            $table->text('personality')->nullable();
            $table->text('purpose')->nullable();
            $table->string('image_path', 70)->nullable();
            $table->boolean('is_archive')->default(false);
            $table->softDeletes()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
