<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('purchase_sources', function (Blueprint $table) {
            $table->id();

            $table->string('source_name')->nullable();
            $table->text('source_des')->nullable();

            $table->softDeletes(); // because model uses SoftDeletes
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('purchase_sources');
    }
};
