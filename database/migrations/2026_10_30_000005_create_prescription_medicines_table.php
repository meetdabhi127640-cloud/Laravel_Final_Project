<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->cascadeOnDelete();
            $table->string('medicine_name');
            $table->string('dosage'); // e.g. 500mg, 1 tablet
            $table->string('frequency'); // e.g. 1-0-1, Once daily, Twice daily after food
            $table->string('duration'); // e.g. 5 days, 2 weeks
            $table->text('instructions')->nullable(); // e.g. Take after meal with water
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_medicines');
    }
};
