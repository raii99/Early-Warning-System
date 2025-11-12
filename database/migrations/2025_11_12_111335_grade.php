<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade'); // removed 'courses'
            $table->string('tahun_akademik');
            $table->integer('semester');
            $table->enum('nilai_huruf', ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E']);
            $table->decimal('bobot', 3, 2);
            $table->decimal('nilai_angka', 5, 2);
            $table->timestamps();

            // Composite unique key
            $table->unique(['student_id', 'course_id', 'tahun_akademik', 'semester']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('grades');
    }
};