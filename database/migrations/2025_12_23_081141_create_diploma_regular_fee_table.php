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
        Schema::create('diploma_fee_structure', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('branch_id');

            $table->decimal('anual_fee', 10, 2)->nullable();
            $table->decimal('exam_fee', 10, 2)->nullable();
            $table->decimal('back_paper_fee', 10, 2)->nullable();

            $table->boolean('is_paper_wise')->default(false);

            $table->decimal('certificate_fee', 10, 2)->nullable();
            $table->decimal('re_admission_fee', 10, 2)->nullable();
            $table->decimal('form_fill_up_fee', 10, 2)->nullable();

            $table->decimal('hostel_fee_sc_st', 10, 2)->nullable();
            $table->decimal('hostel_fee_other', 10, 2)->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diploma_regular_fee');
    }
};
