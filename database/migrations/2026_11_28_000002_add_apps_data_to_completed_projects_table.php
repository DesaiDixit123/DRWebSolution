<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('completedProjects', 'apps_data')) {
            Schema::table('completedProjects', function (Blueprint $table) {
                $table->json('apps_data')->nullable()->after('gallery_images');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('completedProjects', 'apps_data')) {
            Schema::table('completedProjects', function (Blueprint $table) {
                $table->dropColumn('apps_data');
            });
        }
    }
};
