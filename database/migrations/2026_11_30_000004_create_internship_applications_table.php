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
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('internship_vacancy_id')->constrained('internship_vacancies')->cascadeOnDelete();
            $table->string('applicant_name', 120);
            $table->string('applicant_email', 160);
            $table->string('phone', 30);
            $table->string('university', 160);
            $table->string('major', 120);
            $table->unsignedTinyInteger('semester')->default(6);
            $table->string('portfolio_url', 255)->nullable();
            $table->text('motivation');
            $table->string('status', 20)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'internship_vacancy_id'], 'unique_user_vacancy_application');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_applications');
    }
};
