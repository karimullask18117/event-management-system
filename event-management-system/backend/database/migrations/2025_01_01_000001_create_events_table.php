<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventsTable extends Migration
{
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->timestampTz('start_time');
            $table->timestampTz('end_time');
            $table->unsignedInteger('max_capacity');
            $table->timestampsTz();
        });
    }

    public function down()
    {
        Schema::dropIfExists('events');
    }
}
