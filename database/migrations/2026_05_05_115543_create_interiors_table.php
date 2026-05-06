<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInteriorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('interiors', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('image');
        $table->integer('area');
        $table->integer('rooms');
        $table->string('type');
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('interiors');
}}
