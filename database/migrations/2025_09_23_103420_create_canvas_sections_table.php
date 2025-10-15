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
        Schema::create('canvas_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('canvas_id')->constrained('business_canvases')->cascadeOnDelete();
            $table->enum('section_type',[ 'partners','activities','resources','value','relationships','channels','segments','costs','revenues' ]);
            $table->text('content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('canvas_sections');
    }
};
