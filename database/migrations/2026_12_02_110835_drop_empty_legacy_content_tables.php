<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['projects', 'posts'] as $tableName) {
            if (Schema::hasTable($tableName) && ! DB::table($tableName)->exists()) {
                Schema::drop($tableName);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->text('description');
                $table->string('image_url')->nullable();
                $table->string('project_url')->nullable();
                $table->string('github_url')->nullable();
                $table->string('technologies')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table): void {
                $table->id();
                $table->string('username')->nullable();
                $table->text('bio')->nullable();
                $table->string('image')->nullable();
                $table->timestamps();
            });
        }
    }
};
