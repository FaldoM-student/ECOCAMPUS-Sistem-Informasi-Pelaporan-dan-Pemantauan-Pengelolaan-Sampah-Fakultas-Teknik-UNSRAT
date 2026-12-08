<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->restrictOnDelete();
            $table->foreignId('changed_by')->constrained('users')->restrictOnDelete();
            $table->string('from_status', 15)->nullable();
            $table->string('to_status', 15);
            $table->string('note', 300)->nullable();
            $table->dateTime('changed_at');

            $table->index(['report_id', 'changed_at'], 'idx_history_report');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_histories');
    }
};