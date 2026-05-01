<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->string('gender')->nullable()->after('phone_number');
            $table->date('date')->nullable()->after('gender');
            $table->string('address_1')->nullable()->after('date');
            $table->string('address_2')->nullable()->after('address_1');
            $table->string('city')->nullable()->after('country');
            $table->string('zip')->nullable()->after('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
