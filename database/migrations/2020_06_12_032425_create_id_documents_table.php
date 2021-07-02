<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIDDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('id_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->string('type');
            $table->string('number');
            $table->string('scan', 1000);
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
        Schema::dropIfExists('i_d_documents');
    }
}
