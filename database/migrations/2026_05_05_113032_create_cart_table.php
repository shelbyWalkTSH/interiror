<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartTable extends Migration
{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('interior_id');
            $table->timestamps();

            // чтобы не было дублей
            $table->unique(['user_id', 'interior_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
}
