<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day_of_week')->unique();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('is_working')->default(true);
            $table->timestamps();
        });

        $now = now();
        $schedules = [];
        foreach ([1, 2, 3, 4, 5] as $day) {
            $schedules[] = [
                'day_of_week' => $day,
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_working' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('work_schedules')->insert($schedules);
    }

    public function down(): void
    {
        Schema::dropIfExists('work_schedules');
    }
};
