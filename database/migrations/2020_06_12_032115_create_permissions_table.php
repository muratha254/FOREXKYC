<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->integer('create_customer')->nullable();
            $table->integer('edit_customer')->nullable();
            $table->integer('delete_customer')->nullable();
            $table->integer('create_transaction')->nullable();
            $table->integer('edit_transaction')->nullable();
            $table->integer('delete_transaction')->nullable();
            $table->integer('mark_as_suspicious')->nullable();
            $table->integer('generate_excel_reports')->nullable();
            $table->integer('branch_permissions')->nullable();
            $table->integer('user_permissions')->nullable();
            $table->string('branches')->nullable();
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
        Schema::dropIfExists('permissions');
    }
}
