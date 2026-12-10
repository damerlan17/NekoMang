<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reading_progress', function (Blueprint $table) {
            $table->unsignedSmallInteger('scroll_position')->default(0);
            $table->unsignedBigInteger('observed_at')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('reading_progress', function (Blueprint $table) {
            $table->dropColumn(['scroll_position', 'observed_at']);
        });
    }
};
