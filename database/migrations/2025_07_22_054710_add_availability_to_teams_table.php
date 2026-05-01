<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAvailabilityToTeamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teams', function (Blueprint $table) {
            // Stores an array of weekday names, e.g., ["saturday", "sunday"]
            $table->json('unavailable_days')->nullable()->after('expertise');
            
            // Stores an array of time ranges, e.g., [{"start":"12:00", "end":"13:00"}]
            $table->json('unavailable_times')->nullable()->after('unavailable_days');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn(['unavailable_days', 'unavailable_times']);
        });
    }
}
