<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('medications', function (Blueprint $table) {
        $table->date('schedule')->nullable(); // date when medication should be taken
    });
}

public function down()
{
    Schema::table('medications', function (Blueprint $table) {
        $table->dropColumn('schedule');
    });
}};