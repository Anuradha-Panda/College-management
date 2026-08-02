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
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            $table->string('roll_no')->nullable();
            $table->string('name');
            $table->string('mobile', 15);
            $table->string('email')->nullable();

            $table->string('category')->nullable();

            $table->unsignedBigInteger('course_id')->nullable();
            $table->string('branch')->nullable();

            $table->unsignedBigInteger('academin_year')->nullable();

            $table->string('image')->nullable();
            $table->string('certificate_10th')->nullable();
            $table->string('certificate_12th')->nullable();
            $table->string('graduation_certificate')->nullable();

            $table->string('mark_10th')->nullable();
            $table->string('mark_12th')->nullable();
            $table->string('mark_graduation')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
