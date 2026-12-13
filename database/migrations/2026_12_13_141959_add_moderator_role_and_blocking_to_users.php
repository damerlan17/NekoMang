
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('roles')->where('slug', 'moderator')->exists()) {
            DB::table('roles')->insert([
                'name' => 'Модератор',
                'slug' => 'moderator',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_blocked')
                ->default(false);

            $table->text('block_reason')
                ->nullable();

            $table->timestamp('blocked_at')
                ->nullable();

            $table->foreignId('blocked_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        $moderatorId = DB::table('roles')
            ->where('slug', 'moderator')
            ->value('id');

        $readerId = DB::table('roles')
            ->where('slug', 'reader')
            ->value('id');

        if ($moderatorId !== null) {
            DB::table('users')
                ->where('role_id', $moderatorId)
                ->update([
                    'role_id' => $readerId,
                ]);

            DB::table('roles')
                ->where('id', $moderatorId)
                ->delete();
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('blocked_by');

            $table->dropColumn([
                'is_blocked',
                'block_reason',
                'blocked_at',
            ]);
        });
    }
};
