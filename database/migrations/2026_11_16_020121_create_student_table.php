<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student')) {
            return;
        }

        Schema::create('student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('student_id', 50)->nullable()->unique();
            $table->string('name', 100);
            $table->string('lastname', 100);
            $table->string('middlename', 100)->nullable();
            $table->string('department_id', 50)->nullable();
            $table->timestamps();

            $table->foreign('department_id')
                ->references('department_id')
                ->on('department');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student');
    }
};
