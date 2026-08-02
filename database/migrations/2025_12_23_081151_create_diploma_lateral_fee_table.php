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
        Schema::create('diploma_lateral_fee', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('branch_id');

            $table->decimal('lateral_anual_fee', 10, 2)->nullable();
            $table->decimal('lateral_exam_fee', 10, 2)->nullable();

            $table->boolean('lateral_is_paper_wise')->default(false);
            $table->decimal('lateral_back_paper_fee', 10, 2)->nullable();

            $table->decimal('lateral_certificate_fee', 10, 2)->nullable();
            $table->decimal('lateral_re_admission_fee', 10, 2)->nullable();
            $table->decimal('lateral_form_fill_up_fee', 10, 2)->nullable();

            $table->decimal('lateral_hostel_fee_sc_st', 10, 2)->nullable();
            $table->decimal('lateral_hostel_fee_other', 10, 2)->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diploma_lateral_fee');
    }
};
