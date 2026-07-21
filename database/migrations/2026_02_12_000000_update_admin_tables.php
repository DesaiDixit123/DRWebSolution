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
        // 1. SERVICES Table Updates
        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('service_name');
            $table->string('icon')->nullable()->after('image');
            $table->decimal('price', 10, 2)->nullable()->after('icon');
            $table->integer('order_index')->default(0)->after('price');
            $table->string('seo_title')->nullable()->after('status');
            $table->text('seo_description')->nullable()->after('seo_title');
        });

        // 2. SUBSERVICES Table Updates
        Schema::table('subservices', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('subservice_name');
            $table->decimal('price', 10, 2)->nullable()->after('description');
            $table->integer('order_index')->default(0)->after('price');
            $table->string('seo_title')->nullable()->after('status');
            $table->text('seo_description')->nullable()->after('seo_title');
        });

        // 3. PROJECTS Table Updates
        Schema::table('projects', function (Blueprint $table) {
            $table->unsignedBigInteger('service_id')->nullable()->after('client_id');
            $table->string('file_path')->nullable()->after('budget');
            $table->text('notes')->nullable()->after('file_path');
            
            // Foreign key if services exist
            $table->foreign('service_id')->references('id')->on('services')->onDelete('set null');
        });

        // 4. ENQUIRIES Table Updates
        Schema::table('inquiries', function (Blueprint $table) {
            $table->unsignedBigInteger('converted_client_id')->nullable()->after('status');
            $table->foreign('converted_client_id')->references('id')->on('clients')->onDelete('set null');
        });

        // 5. BLOGS Table
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->longText('content')->nullable(); // Rich Text
            $table->string('category')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->integer('view_count')->default(0);
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });

        // 6. TESTIMONIALS Table
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('designation')->nullable();
            $table->text('review');
            $table->integer('rating')->default(5); // 1-5
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // 7. TEAMS Table
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('designation');
            $table->string('photo')->nullable();
            $table->json('social_links')->nullable(); // Store JSON for FB, LinkedIn, etc.
            $table->boolean('status')->default(1);
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // 8. SETTINGS Table (Key-Value Store)
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['slug', 'icon', 'price', 'order_index', 'seo_title', 'seo_description']);
        });

        Schema::table('subservices', function (Blueprint $table) {
            $table->dropColumn(['slug', 'price', 'order_index', 'seo_title', 'seo_description']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['service_id', 'file_path', 'notes']);
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropForeign(['converted_client_id']);
            $table->dropColumn('converted_client_id');
        });

        Schema::dropIfExists('blogs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('settings');
    }
};
