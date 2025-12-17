<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('medications', 'user_id')) {
            Schema::table('medications', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            });
        }

        if (!Schema::hasColumn('medications', 'time')) {
            Schema::table('medications', function (Blueprint $table) {
                $table->time('time')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('medications', 'user_id')) {
            Schema::table('medications', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }

        if (Schema::hasColumn('medications', 'time')) {
            Schema::table('medications', function (Blueprint $table) {
                $table->dropColumn('time');
            });
        }
    }
};



