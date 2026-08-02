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
        Schema::create('agent_commissions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('agent_id');
            $table->unsignedBigInteger('course_id');
            $table->decimal('price', 10, 2)->nullable();

            $table->softDeletes();
            $table->timestamps();

            // (Optional) Foreign Keys
            // $table->foreign('agent_id')->references('id')->on('agents')->onDelete('cascade');
            // $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_commissions');
    }
};
