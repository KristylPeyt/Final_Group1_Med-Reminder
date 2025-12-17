<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMedicationsTableAddUserIdAndTime extends Migration
{
    public function up()
    {
        Schema::table('medications', function (Blueprint $table) {
            if (!Schema::hasColumn('medications', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('medications', 'time')) {
                $table->time('time')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('medications', function (Blueprint $table) {
            if (Schema::hasColumn('medications', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('medications', 'time')) {
                $table->dropColumn('time');
            }
        });
    }
}



