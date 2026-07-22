<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->unsignedBigInteger('division_id');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->date('assignment_date');
            $table->date('deadline');
            $table->enum('status', [
                'created', 'assigned', 'shooting', 'editing', 
                'revision', 'ready_to_air', 'on_air', 'completed'
            ])->default('created');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};