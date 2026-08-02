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
    Schema::create('agents', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->string('gender')->nullable();
        $table->string('email')->nullable();
        $table->string('phone')->nullable();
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

        $table->string('status')->default(1); 

        $table->softDeletes(); 
        $table->timestamps(); 
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
