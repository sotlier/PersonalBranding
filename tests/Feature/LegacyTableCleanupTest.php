<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('legacy table cleanup preserves populated tables and drops empty ones', function () {
    Schema::create('projects', function (Blueprint $table): void {
        $table->id();
    });
    Schema::create('posts', function (Blueprint $table): void {
        $table->id();
    });
    DB::table('projects')->insert(['id' => 1]);

    $migration = require base_path('database/migrations/2026_12_02_110835_drop_empty_legacy_content_tables.php');
    $migration->up();

    $this->assertDatabaseCount('projects', 1);
    expect(Schema::hasTable('posts'))->toBeFalse();
});
