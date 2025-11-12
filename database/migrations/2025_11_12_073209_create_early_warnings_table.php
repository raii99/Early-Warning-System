// database/migrations/2024_01_03_create_early_warnings_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('early_warnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users');
            $table->integer('semester');
            $table->decimal('ips', 3, 2);
            $table->integer('sks_diambil');
            $table->integer('sks_lulus');
            $table->enum('tingkat_risiko', ['rendah', 'sedang', 'tinggi']);
            $table->string('kategori');
            $table->text('rekomendasi');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('early_warnings');
    }
};