<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('title');
            $table->text('slug');
            $table->longText('content');
            $table->unsignedInteger('blog_categories_id');
            $table->string('tags')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->nullable();
            $table->string('feature')->nullable();
            $table->text('excerpt')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->dateTime('published_at');
            $table->text('meta_tags')->nullable();
            $table->text('meta_description')->nullable();
            $table->foreignId('user_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('blogs');
    }
}
