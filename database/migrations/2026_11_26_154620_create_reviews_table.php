<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A previous SQLite migration may have created this table before failing.
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->foreignId('manga_id')
                    ->constrained('manga')
                    ->cascadeOnDelete();

                $table->unsignedTinyInteger('rating');

                $table->text('comment')->nullable();

                $table->timestamps();

                $table->unique(['user_id', 'manga_id']);
            });
        }

        // SQLite does not support ALTER TABLE ... ADD CONSTRAINT.
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE reviews ADD CONSTRAINT reviews_rating_check
CHECK (rating BETWEEN 1 AND 5)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};