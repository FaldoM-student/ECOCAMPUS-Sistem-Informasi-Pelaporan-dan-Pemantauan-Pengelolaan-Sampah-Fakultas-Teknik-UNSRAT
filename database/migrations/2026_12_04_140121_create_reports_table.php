<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_number', 20)->unique();
            $table->foreignId('reporter_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('waste_spot_id')->constrained('waste_spots')->restrictOnDelete();
            $table->string('waste_type', 20); // ORGANIK, ANORGANIK
            $table->string('photo_path', 255);
            $table->string('description', 500)->nullable();
            $table->dateTime('incident_time');
            $table->dateTime('submitted_at');
            $table->string('status', 15)->default('DILAPORKAN'); // DILAPORKAN, DIPROSES, SELESAI
            $table->dateTime('updated_at');

            // Indeks komposit sesuai SAD Section 7.3
            $table->index(['reporter_id', 'submitted_at'], 'idx_reports_reporter');
            $table->index(['status', 'submitted_at'], 'idx_reports_status_submitted');
            $table->index(['submitted_at', 'status'], 'idx_reports_submitted');
            $table->index(['waste_spot_id', 'status', 'submitted_at'], 'idx_reports_spot_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};