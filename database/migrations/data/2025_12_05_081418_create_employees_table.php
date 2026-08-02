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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            $table->string('employee_id')->unique();   // custom employee code/id
            $table->string('user_type')->nullable();   // admin, staff, etc.

            $table->string('name');
            $table->string('gender')->nullable();
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('altr_phone')->nullable();
            $table->date('dob')->nullable();
            $table->text('address')->nullable();
            $table->string('qualification')->nullable();
            $table->string('experience')->nullable();
            $table->date('joining_date')->nullable();
            $table->string('photo')->nullable();

            $table->string('adhaar_number')->nullable();
            $table->string('adhaar_photo')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('pan_photo')->nullable();

            $table->string('status')->default('active');

            $table->softDeletes();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
