<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->string('session_key', 64);
                $table->date('work_date');
                $table->timestamp('check_in_at');
                $table->timestamp('check_out_at')->nullable();
                $table->timestamps();

                $table->unique(['session_key', 'work_date']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
