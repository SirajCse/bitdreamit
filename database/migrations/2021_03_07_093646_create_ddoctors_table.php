<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDdoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ddoctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('department_id');
            $table->string('image')->nullable();
            $table->text('short_details')->nullable();
            $table->text('details')->nullable();
            $table->string('status')->nullable();
            $table->string('feature')->nullable();
            $table->string('social_media')->nullable();
            $table->string('schedule')->nullable();
            $table->string('specialist')->nullable();
            $table->string('designation')->nullable();
            $table->string('degree')->nullable();
            $table->string('office')->nullable();
            $table->string('area_of_expertise')->nullable();
            $table->string('gender')->nullable();
            $table->string('day')->nullable();
            $table->string('saturday')->nullable();
            $table->string('sunday')->nullable();
            $table->string('monday')->nullable();
            $table->string('tuesday')->nullable();
            $table->string('wednesday')->nullable();
            $table->string('thursday')->nullable();
            $table->string('friday')->nullable();
            $table->string('time')->nullable();
            $table->string('meta_tags')->nullable();
            $table->string('meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ddoctors');
    }
}
