<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ─────────────────────────────────────────────────────────────────────────────
// USE THIS MIGRATION IF YOU ALREADY HAVE A students TABLE with data
// Run: php artisan make:migration add_columns_to_students_table
// Then paste this content into that new file.
// ─────────────────────────────────────────────────────────────────────────────
return new class extends Migration
{
    public function up()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('student_id')->nullable()->unique()->after('id');
            $table->string('school_year')->nullable()->after('course');
        });
    }

    public function down()
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['student_id', 'school_year']);
        });
    }
};
