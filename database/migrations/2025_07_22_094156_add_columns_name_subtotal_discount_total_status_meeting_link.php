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
        Schema::table('purchases', function (Blueprint $table) {
            //
            $table->decimal('subtotal', 10, 2)->nullable()->after('services');
            $table->decimal('discount', 10, 2)->nullable()->after('subtotal');
            $table->decimal('vat', 10, 2)->nullable()->after('discount');
            $table->decimal('total', 10, 2)->nullable()->after('vat');
            $table->string('status')->nullable()->after('total');
            $table->text('meeting_link')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            //
        });
    }
};
