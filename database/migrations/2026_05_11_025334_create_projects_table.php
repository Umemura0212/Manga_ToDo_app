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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20);
            $table->date('project_limit')->nullable();
            $table->text('memo')->nullable();
            $table->unsignedTinyInteger('plot_progress')->default(0);
            $table->unsignedTinyInteger('name_progress')->default(0);
            $table->unsignedTinyInteger('draft_progress')->default(0);
            $table->unsignedTinyInteger('line_progress')->default(0);
            $table->unsignedTinyInteger('finishing_progress')->default(0);
            $table->unsignedTinyInteger('total')->default(0);
            $table->string('story', 50)->nullable();
            $table->unsignedInteger('page')->nullable();
            $table->softDeletes()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
