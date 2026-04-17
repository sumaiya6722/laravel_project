<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFavoritesTable extends Migration
{
    public function up()
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id'); // User ID (unsignedBigInteger)
            $table->unsignedBigInteger('pet_id'); // Pet ID (unsignedBigInteger)
            $table->timestamps(); // created_at, updated_at

            // Add foreign key constraints
            $table->foreign('user_id')->references('id')->on('registers')->onDelete('cascade');
            $table->foreign('pet_id')->references('id')->on('pet_information')->onDelete('cascade');
        });
    }

    
    public function down()
    {
        Schema::dropIfExists('favorites');
    }
}
