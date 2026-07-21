<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  // database/migrations/xxxx_xx_xx_create_project_payments_table.php
public function up(): void
{
    Schema::create('project_payments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('project_id'); // FK -> client_project_histories.id
        $table->date('payment_date');
        $table->decimal('amount', 10, 2);
        $table->enum('mode', ['Cash','UPI','Bank','Card','Other'])->nullable();
        $table->string('reference')->nullable();   // UTR/Txn no.
        $table->text('note')->nullable();
        $table->timestamps();

        $table->foreign('project_id')
              ->references('id')->on('client_project_histories')
              ->onDelete('cascade');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('project_payments');
    }
};
