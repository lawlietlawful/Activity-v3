<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->index('course', 'students_course_index');
            $table->index('created_at', 'students_created_at_index');
            $table->index(['last_name', 'first_name'], 'students_name_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role', 'users_role_index');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_index');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_course_index');
            $table->dropIndex('students_created_at_index');
            $table->dropIndex('students_name_index');
        });
    }
};
