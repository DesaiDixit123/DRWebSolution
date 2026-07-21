<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('clients', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique()->nullable();
        $table->string('phone', 20);
        $table->string('alternate_phone', 20)->nullable();
        $table->string('company_name')->nullable();
        $table->string('gst_number')->nullable();
        $table->text('address')->nullable();
        $table->string('city', 100)->nullable();
        $table->string('state', 100)->nullable();
        $table->string('country', 100)->default('India');
        $table->string('pincode', 10)->nullable();
        $table->string('website')->nullable();
        $table->string('industry')->nullable();
        $table->string('contact_person')->nullable();
        $table->string('designation')->nullable();
        $table->tinyInteger('status')->default(1);
        $table->unsignedBigInteger('created_by')->nullable();
        $table->unsignedBigInteger('updated_by')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
