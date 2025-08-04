<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('num');
            $table->string('price')->default('10000');
            $table->enum('room_type', ['room', 'chalet'])->default('room');
            $table->enum('location', ['inner', 'outer'])->default('inner');
            $table->enum('gender', ['male', 'female'])->default('male');
            $table->boolean('is_available')->default(true);
            $table->unsignedBigInteger('floor_id');
            $table->timestamps();

            $table->foreign('floor_id')->references('id')->on('floors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};
