<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('completedProjects', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Project Title
            $table->string('slug')->unique();

            // Relations
            $table->unsignedBigInteger('service_id')->nullable(); // Main service
            $table->unsignedBigInteger('sub_service_id')->nullable(); // Sub service
            $table->unsignedBigInteger('client_id')->nullable(); // Client

            // Links & Media
            $table->string('project_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('image')->nullable(); // Thumbnail / Banner
            $table->string('video')->nullable(); // Project video (mp4 / YouTube embed)

            // Descriptions
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            // Tech Stack
            $table->json('technologies')->nullable(); // Example: ["React", "Node", "MongoDB"]

            // Status
            $table->enum('status', ['completed', 'ongoing', 'pending'])->default('completed');

            $table->timestamps();

            // Foreign Keys
            $table->foreign('service_id')->references('id')->on('services')->onDelete('set null');
            $table->foreign('sub_service_id')->references('id')->on('subservices')->onDelete('set null');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('completedProjects');
    }
};
