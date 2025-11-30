<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /*
    ToDo: Create a migration that creates all tables for the following user stories

    For an example on how a UI for an api using this might look like, please try to book a show at https://in.bookmyshow.com/.
    To not introduce additional complexity, please consider only one cinema.

    Please list the tables that you would create including keys, foreign keys and attributes that are required by the user stories.

    ## User Stories

    **Movie exploration**
    * As a user I want to see which films can be watched and at what times
    * As a user I want to only see the shows which are not booked out

    **Show administration**
    * As a cinema owner I want to run different films at different times
    * As a cinema owner I want to run multiple films at the same time in different showrooms

    **Pricing**
    * As a cinema owner I want to get paid differently per show
    * As a cinema owner I want to give different seat types a percentage premium, for example 50 % more for vip seat

    **Seating**
    * As a user I want to book a seat
    * As a user I want to book a vip seat/couple seat/super vip/whatever
    * As a user I want to see which seats are still available
    * As a user I want to know where I'm sitting on my ticket
    * As a cinema owner I don't want to configure the seating for every show
    */

    public function up(): void
    {
        \Illuminate\Support\Facades\Schema::create('movies', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('duration');
            $table->timestamps();
        });

        \Illuminate\Support\Facades\Schema::create('showrooms', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('capacity');
            $table->timestamps();
        });

        \Illuminate\Support\Facades\Schema::create('seat_types', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('premium_percentage', 5, 2)->default(0);
            $table->timestamps();
        });

        \Illuminate\Support\Facades\Schema::create('seats', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('showroom_id');
            $table->unsignedBigInteger('seat_type_id');
            $table->string('row_number');
            $table->integer('seat_number');
            $table->timestamps();

            $table->foreign('showroom_id')->references('id')->on('showrooms')->onDelete('cascade');
            $table->foreign('seat_type_id')->references('id')->on('seat_types')->onDelete('cascade');
            $table->unique(['showroom_id', 'row_number', 'seat_number']);
        });

        \Illuminate\Support\Facades\Schema::create('shows', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('movie_id');
            $table->unsignedBigInteger('showroom_id');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->decimal('base_price', 10, 2);
            $table->timestamps();

            $table->foreign('movie_id')->references('id')->on('movies')->onDelete('cascade');
            $table->foreign('showroom_id')->references('id')->on('showrooms')->onDelete('cascade');
        });

        \Illuminate\Support\Facades\Schema::create('bookings', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('show_id');
            $table->unsignedBigInteger('seat_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('status')->default('confirmed');
            $table->timestamps();

            $table->foreign('show_id')->references('id')->on('shows')->onDelete('cascade');
            $table->foreign('seat_id')->references('id')->on('seats')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->unique(['show_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\Schema::dropIfExists('bookings');
        \Illuminate\Support\Facades\Schema::dropIfExists('shows');
        \Illuminate\Support\Facades\Schema::dropIfExists('seats');
        \Illuminate\Support\Facades\Schema::dropIfExists('seat_types');
        \Illuminate\Support\Facades\Schema::dropIfExists('showrooms');
        \Illuminate\Support\Facades\Schema::dropIfExists('movies');
    }
};
