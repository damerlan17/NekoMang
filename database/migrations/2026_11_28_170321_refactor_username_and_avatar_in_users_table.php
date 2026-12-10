<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $lengthFunction = DB::connection()->getDriverName() === 'sqlite'
            ? 'LENGTH'
            : 'CHAR_LENGTH';

        if (DB::table('users')
            ->whereRaw($lengthFunction . '(name) > 50')
            ->exists()) {
            throw new \RuntimeException(
                'Existing usernames exceed 50 characters.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'username');
            $table->renameColumn('avatar', 'avatar_url');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->change();

            $table->string('avatar_alt')
                ->nullable()
                ->after('avatar_url');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameIndex(
                'users_name_unique',
                'users_username_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar_alt');
            $table->string('username', 255)->change();
            $table->renameIndex(
                'users_username_unique',
                'users_name_unique'
            );
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('username', 'name');
            $table->renameColumn('avatar_url', 'avatar');
        });
    }
};