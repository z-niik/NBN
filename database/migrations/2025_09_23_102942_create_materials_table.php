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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('title',150);
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained('categories');
            $table->string('city',100)->nullable();
            $table->string('province',100)->nullable();
            $table->decimal('latitude',10,7)->nullable();
            $table->decimal('longitude',10,7)->nullable();
            $table->decimal('quantity',12,2);
            $table->string('unit',50);
            $table->enum('provider_type',['producer','broker']);
            $table->decimal('price',12,2);
            $table->string('currency',10)->default('IRT');
            $table->date('production_date')->nullable();
            $table->string('delivery_method')->nullable();
            $table->json('images')->nullable();
            $table->string('video')->nullable();
            $table->enum('status',['active','pending','expired'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
