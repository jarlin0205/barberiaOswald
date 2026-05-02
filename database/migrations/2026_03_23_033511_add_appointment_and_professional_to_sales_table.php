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
        Schema::table('sales', function (Blueprint $table) {
            $table->unsignedBigInteger('appointment_id')->nullable()->after('id');
            $table->foreign('appointment_id')->references('id')->on('appointments')->onDelete('set null');
            
            $table->unsignedBigInteger('professional_id')->nullable()->after('appointment_id');
            $table->foreign('professional_id')->references('id')->on('professionals')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['appointment_id']);
            $table->dropColumn('appointment_id');
            $table->dropForeign(['professional_id']);
            $table->dropColumn('professional_id');
        });
    }
};
