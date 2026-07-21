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
      Schema::create('client_project_histories', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('client_id');
    $table->string('project_name');
    $table->text('project_description')->nullable();
    $table->date('start_date')->nullable();
    $table->date('end_date')->nullable();
    $table->enum('status', ['Pending','Ongoing','Completed','On Hold'])->default('Pending');
    $table->decimal('budget',10,2)->nullable();
    $table->decimal('amount_received',10,2)->nullable();
    $table->string('assigned_team')->nullable();
    $table->string('technologies_used')->nullable();
    $table->text('feedback')->nullable();
    $table->timestamps();

    $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_project_histories');
    }
};
