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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('company');
            $table->string('period', 100);
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('experiences')->insert([
            [
                'role' => 'Mandarin Teacher',
                'company' => 'AI-XIN MANDARIN SCHOOL',
                'period' => '2009 - 2009',
                'description' => 'Taught Mandarin at AI-XIN MANDARIN SCHOOL.',
                'sort_order' => 0,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'role' => 'Executive Marketing',
                'company' => 'PT. TIGA DUA PROPERTY',
                'period' => '2009 - 2010',
                'description' => 'Worked in executive marketing at PT. TIGA DUA PROPERTY.',
                'sort_order' => 1,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'role' => 'Founder & Owner',
                'company' => 'Candice Wholesale Denim Trading Company',
                'period' => '2012 - Present',
                'description' => 'Developing and operating my own wholesale denim trading company.',
                'sort_order' => 2,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
