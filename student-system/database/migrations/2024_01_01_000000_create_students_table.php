<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ─────────────────────────────────────────────────────────────────────────────
// USE THIS MIGRATION IF YOU ARE STARTING FRESH (new project / no students table)
// ─────────────────────────────────────────────────────────────────────────────
return new class extends Migration
{
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->nullable()->unique();   // NEW
            $table->string('first_name');
            $table->string('last_name');
            $table->integer('age');
            $table->string('course');
            $table->string('school_year')->nullable();            // NEW
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('students');
    }
};
