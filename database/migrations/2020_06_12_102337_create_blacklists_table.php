<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlacklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blacklists', function (Blueprint $table) {
            $table->id();
            $table->string('Blacklist_ID')->nullable();
            $table->string('Name1')->nullable();
            $table->string('Name2')->nullable();
            $table->string('ID_NUM')->nullable();
            $table->string('Phone1')->nullable();
            $table->string('ALIAS1')->nullable();
            $table->string('ALIAS2')->nullable();
            $table->string('ALIAS3')->nullable();
            $table->string('DOB')->nullable();
            $table->string('Country')->nullable();
            $table->string('List')->nullable();
            $table->string('Memo',1000)->nullable();
            $table->string('local')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blacklists');
    }
}
