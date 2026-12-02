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
        Schema::table('experiences', function (Blueprint $table) {
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
        });

        DB::table('experiences')
            ->select(['id', 'period'])
            ->orderBy('id')
            ->each(function (object $experience): void {
                if (! preg_match('/^(\d{4})(?:\s*[-–]\s*(\d{4}|present|current))?$/i', trim($experience->period), $matches)) {
                    return;
                }

                $startYear = $matches[1];
                $endYear = $matches[2] ?? null;

                DB::table('experiences')
                    ->where('id', $experience->id)
                    ->update([
                        'start_date' => $startYear.'-01-01',
                        'end_date' => $endYear !== null && ctype_digit($endYear)
                            ? $endYear.'-12-31'
                            : ($endYear === null ? $startYear.'-12-31' : null),
                    ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date']);
        });
    }
};
