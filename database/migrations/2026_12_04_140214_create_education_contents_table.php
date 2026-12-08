<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_contents', function (Blueprint $table) {
            $table->id();
            $table->string('waste_type', 20); // ORGANIK, ANORGANIK
            $table->string('title', 100);
            $table->text('body');
            $table->timestamps();

            $table->index('waste_type', 'idx_education_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_contents');
    }
};