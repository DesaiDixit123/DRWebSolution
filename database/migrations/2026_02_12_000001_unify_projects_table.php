<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add missing columns to projects table
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'feedback')) {
                $table->text('feedback')->nullable();
            }
            if (!Schema::hasColumn('projects', 'technologies')) {
                $table->string('technologies')->nullable(); // Was technologies_used
            }
        });

        // 2. Add new FK column to project_payments
        Schema::table('project_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('real_project_id')->nullable()->after('project_id');
            $table->foreign('real_project_id')->references('id')->on('projects')->onDelete('cascade');
        });

        // 3. Migrate Data
        $histories = DB::table('client_project_histories')->get();
        foreach ($histories as $history) {
            // Map fields
            $projectId = DB::table('projects')->insertGetId([
                'client_id' => $history->client_id,
                'name' => $history->project_name,
                'description' => $history->project_description,
                'status' => $history->status,
                'start_date' => $history->start_date,
                'end_date' => $history->end_date,
                'budget' => $history->budget,
                'feedback' => $history->feedback,
                'technologies' => $history->technologies_used,
                'created_at' => $history->created_at,
                'updated_at' => $history->updated_at,
                // New fields (service_id, notes, file_path) will be null for migrated data
            ]);

            // Update payments
            DB::table('project_payments')
                ->where('project_id', $history->id) // Assuming project_id referred to client_project_histories.id
                ->update(['real_project_id' => $projectId]);
        }

        // 4. Drop old FK and column, rename new one
        // Note: SQLite/MySQL differences in dropping FKs. Assuming MySQL.
        Schema::table('project_payments', function (Blueprint $table) {
            $table->dropForeign(['project_id']); // Default name constraint
            $table->dropColumn('project_id');
        });

         Schema::table('project_payments', function (Blueprint $table) {
            $table->renameColumn('real_project_id', 'project_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reversing this is hard/destructive.
    }
};
