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
        Schema::table('teams', function (Blueprint $table) {
            //
            $table->text('experience')->nullable()->after('message');
            $table->text('specialization')->nullable()->after('experience');
            $table->text('reg_no')->nullable()->after('specialization');
            $table->text('language')->nullable()->after('reg_no');
            $table->text('about')->nullable()->after('language');
            $table->text('expertise')->nullable()->after('about');
            $table->text('services')->nullable()->after('expertise');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            //
        });
    }
};
