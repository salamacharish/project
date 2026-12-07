<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Change users.role default from 'user' to 'student'
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->change();
        });

        // Enforce 1:0..1 users -> student by making student.user_id unique
        $database = config('database.connections.mysql.database');

        $uniqueExists = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $database)
            ->where('TABLE_NAME', 'student')
            ->where('INDEX_NAME', 'student_user_id_unique')
            ->exists();

        if (! $uniqueExists) {
            Schema::table('student', function (Blueprint $table) {
                $table->unique('user_id');
            });
        }

        // Recreate the user_id FK with ON DELETE CASCADE
        $fkName = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', $database)
            ->where('TABLE_NAME', 'student')
            ->where('COLUMN_NAME', 'user_id')
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->value('CONSTRAINT_NAME');

        if ($fkName) {
            Schema::table('student', function (Blueprint $table) use ($fkName) {
                $table->dropForeign($fkName);
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::table('student', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('no action');
            $table->dropUnique(['user_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
        });
    }
};
