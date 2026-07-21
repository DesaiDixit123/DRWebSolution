<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  // database/migrations/xxxx_xx_xx_create_project_updates_table.php
public function up(): void
{
    Schema::create('project_updates', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('project_id');
        $table->enum('status', ['Pending','Ongoing','Completed','On Hold'])->default('Ongoing');
        $table->unsignedTinyInteger('progress_percent')->default(0); // 0..100
        $table->date('expected_end_date')->nullable(); // ETA
        $table->text('comment')->nullable();
        $table->timestamps();

        $table->foreign('project_id')
              ->references('id')->on('client_project_histories')
              ->onDelete('cascade');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('project_updates');
    }
};
