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
        Schema::create('shelf_managments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('area')->nullable();
            $table->unsignedBigInteger('rack')->nullable();

            $table->string('shelf')->nullable();
            $table->text('des')->nullable();

            $table->softDeletes(); // for SoftDeletes trait
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shelf_managments');
    }
};
