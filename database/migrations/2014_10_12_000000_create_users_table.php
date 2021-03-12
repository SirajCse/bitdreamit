<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('profile_image')->nullable();
            $table->boolean('email_verified')->default(0);
            /*$table->boolean('email_verified')->default(0)->change();*/
            $table->text('email_verify_token')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('phone_verified')->default(0);
            $table->text('phone_verify_otp')->nullable();
            $table->tinyInteger('status')->default(0)->comment('1 => active,0=>undefined,2=>deactive,3=>band');
            $table->text('address')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('country')->nullable();
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
