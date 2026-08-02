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
        Schema::create('btech_fee_structure', function (Blueprint $table) {
            $table->id();

            $table->string('course_name')->nullable();
            $table->unsignedBigInteger('branch_id');

            $table->decimal('anual_fee', 10, 2)->nullable();
            $table->decimal('exam_fee', 10, 2)->nullable();

            $table->decimal('back_paper_fee', 10, 2)->nullable();
            $table->boolean('is_paper_wise')->default(0);

            $table->decimal('certificate_fee', 10, 2)->nullable();
            $table->decimal('re_admission_fee', 10, 2)->nullable();
            $table->decimal('form_fill_up_fee', 10, 2)->nullable();

            $table->decimal('hostel_fee_sc_st', 10, 2)->nullable();
            $table->decimal('hostel_fee_other', 10, 2)->nullable();

            $table->softDeletes(); // for SoftDeletes
            $table->timestamps();

            // Optional foreign key
            $table->foreign('branch_id')
                ->references('id')
                ->on('branches')
                ->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('btech_fee_structure');
    }
};
