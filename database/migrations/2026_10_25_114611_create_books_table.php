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
        $table->bigIncrements('id');

        $table->string('title', 150);
        $table->string('author', 100);
        $table->string('publisher', 100);
        $table->string('isbn', 20);
        $table->integer('year');
        $table->integer('price');
        $table->integer('stock')->default(0);

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('books');
}
};
