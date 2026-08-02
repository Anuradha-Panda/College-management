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
        Schema::create('add_books', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('sub_title')->nullable();
            $table->string('accession_no');
            $table->string('isbn');

            $table->unsignedBigInteger('author_id');
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('delay_submission_fine', 10, 2)->nullable();
            $table->decimal('lost_fine', 10, 2)->nullable();

            $table->string('edition')->nullable();
            $table->year('edition_year')->nullable();
            $table->integer('pages')->nullable();

            $table->unsignedBigInteger('source_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('publisher_id')->nullable();
            $table->unsignedBigInteger('area_id')->nullable();
            $table->unsignedBigInteger('rack_id')->nullable();
            $table->unsignedBigInteger('shelf_id')->nullable();

            $table->string('image')->nullable();
            $table->string('pdf')->nullable();
            $table->string('pdf_link')->nullable();

            $table->integer('quantity')->default(1);
            $table->integer('availability')->default(1);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_books');
    }
};
