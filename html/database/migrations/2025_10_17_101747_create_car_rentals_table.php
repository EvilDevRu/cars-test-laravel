<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('car_rentals', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->foreignId('car_id')
                ->constrained('cars')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->timestamp('rental_start')
                ->nullable()
                ->comment('Время начала аренды');

            $table->timestamp('rental_end')
                ->nullable()
                ->comment('Время окончания аренды');

            // Индексы для оптимизации запросов
            $table->index(['car_id', 'rental_start']);
            $table->index(['user_id', 'rental_start']);
            $table->index(['rental_end']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_rentals');
    }
};
