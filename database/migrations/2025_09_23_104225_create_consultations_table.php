<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultant_id')->constrained('users');
            $table->foreignId('user_id')->constrained('users');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->enum('type',['online','in_person']);
            $table->decimal('price',12,2);
            $table->string('currency',10)->default('IRT');
            $table->enum('payment_status',['paid','pending','failed'])->default('pending');
            $table->enum('consultation_status',['scheduled','ongoing','completed','canceled'])->default('scheduled');
            $table->text('summary')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
