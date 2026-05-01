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
            $table->string('google_id')->nullable()->after('email');
            $table->string('phone_number', 20)->nullable()->after('password');
            $table->text('country')->nullable()->after('google_id');
            $table->text('avatar')->nullable()->after('password');
            $table->enum('type', ['user', 'client'])->default('client')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('google_id, phone_number, country, avatar');
        });
    }
};
