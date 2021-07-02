<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForexesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('forexes', function (Blueprint $table) {
            $table->id();
            $table->integer('branch_id');
            $table->integer('customer_id');
            $table->date('date');
            $table->time('time');
            $table->string('type');
            $table->string('from_currency');
            $table->integer('from_amount');
            $table->string('to_currency');
            $table->integer('to_amount');
            $table->string('comments',1000)->nullable();
            $table->integer('user_id');
            $table->integer('local')->nullable();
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
        Schema::dropIfExists('forexes');
    }
}
