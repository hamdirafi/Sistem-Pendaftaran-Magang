<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('internship_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Batch 1 - 2026"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_periods');
    }
};