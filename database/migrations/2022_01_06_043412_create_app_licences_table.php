<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppLicencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_licences', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('licence');
            $table->string('type')->default('Regular');
            $table->dateTime('expired_date');
            $table->text('config')->nullable();
            $table->text('old_config')->nullable();
            $table->string('version')->default('1.0.0');
            $table->text('note')->nullable();
            $table->string('status');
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
        Schema::dropIfExists('app_licences');
    }
}
