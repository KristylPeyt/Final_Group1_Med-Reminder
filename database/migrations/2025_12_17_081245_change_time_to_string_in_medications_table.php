<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('medications', function (Blueprint $table) {
        $table->string('time')->change(); // or ->text() for longer strings
    });
}

public function down()
{
    Schema::table('medications', function (Blueprint $table) {
        $table->time('time')->change();
    });
}

};
