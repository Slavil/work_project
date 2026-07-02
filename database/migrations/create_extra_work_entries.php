<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extra_work_entries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('work_date');
            // 5 показва общия брой допустими цифри, 2 показва двете след десетичната запетая
            $table->decimal('hours', 5, 2);

            $table->string('status')
                ->default('pending');

            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'work_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extra_work_entries');
    }
};