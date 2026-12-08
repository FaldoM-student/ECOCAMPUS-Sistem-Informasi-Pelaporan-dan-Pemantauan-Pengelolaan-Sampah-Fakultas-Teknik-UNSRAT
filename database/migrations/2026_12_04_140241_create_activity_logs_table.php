<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('entity', 30); // WASTE_SPOT, EDUCATION_CONTENT, USER
            $table->unsignedBigInteger('entity_id');
            $table->string('action', 20); // CREATE, UPDATE, DELETE, DEACTIVATE
            $table->text('detail')->nullable();
            $table->dateTime('created_at');

            $table->index(['entity', 'entity_id', 'created_at'], 'idx_activity_entity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};