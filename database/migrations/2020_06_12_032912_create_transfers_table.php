<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->integer('branch_id');
            $table->integer('customer_id');
            $table->string('transfer_provider');
            $table->string('number')->nullable();
            $table->string('type');
            $table->integer('amount');
            $table->string('date');
            $table->string('time');
            $table->string('sending_to_address')->nullable();
            $table->string('sending_to_phone')->nullable();
            $table->string('sending_to_email')->nullable();
            $table->string('sending_to_name')->nullable();
            $table->string('receiving_from_name')->nullable();
            $table->string('receiving_from_address')->nullable();
            $table->string('receiving_from_phone')->nullable();
            $table->string('receiving_from_email')->nullable();
            $table->string('source_of_funds')->nullable();
            $table->string('purpose_of_transfer')->nullable();
            $table->string('relationship')->nullable();
            $table->string('supporting_evidence', 1000)->nullable();
            $table->string('comments',1000)->nullable();
            $table->integer('user_id');
            $table->integer('local')->nullable();  
            $table->strings('country')->nullable();  
            $table->strings('operator')->nullable();      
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
        Schema::dropIfExists('transfers');
    }
}
