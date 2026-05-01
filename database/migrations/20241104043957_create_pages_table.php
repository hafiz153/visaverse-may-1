<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {

        Schema::table('pages', function (Blueprint $table) {
            $table->string('type', 255)->default('page')->after('slug');
            $table->text('date')->nullable()->after('type');
            $table->text('description')->nullable()->after('title');
            $table->string('thumbnail')->nullable()->after('description');
            
        });
    }

    public function down()
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};