<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('author_id');
        $table->string('title');
        $table->year('published_year');
        $table->text('description')->nullable();
        $table->text('content')->nullable();
        $table->timestamps();

        $table->foreign('author_id')->references('id')->on('authors')->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('books');
}

};
