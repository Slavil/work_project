<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('office_attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('office_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('attendance_date');

            $table->string('status')
                ->default('requested');

            $table->text('notes')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            // one attendance request per day
            $table->unique(['user_id', 'attendance_date']);

            // reporting indexes
            $table->index(['attendance_date', 'status']);
            $table->index(['office_id', 'attendance_date']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_attendances');
    }
};