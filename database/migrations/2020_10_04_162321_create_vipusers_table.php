<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVipusersTable extends Migration
{
    /**
     * Run the migrations.$fillable=['','','','','',''];
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vipusers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('full_name');
            $table->string('phone');
            $table->string('email');
            $table->string('plan');
            $table->string('bkash_number');
            $table->string('trans_id');
            $table->text('image');
            $table->string('date');
            $table->text('password');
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
        Schema::dropIfExists('vipusers');
    }
}
