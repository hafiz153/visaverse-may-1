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
            $table->text('rcic_number')->nullable()->after('team_id');
            $table->text('experience_years')->nullable()->after('rcic_number');
            $table->text('company')->nullable()->after('experience_years');
            $table->text('linkedin_profile')->nullable()->after('company');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('rcic_number');
            $table->dropColumn('experience_years');
            $table->dropColumn('company');
            $table->dropColumn('linkedin_profile');
        });
    }
};
