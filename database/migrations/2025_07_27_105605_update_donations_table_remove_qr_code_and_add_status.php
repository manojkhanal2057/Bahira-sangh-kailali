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
          Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('qr_code_path'); // Remove QR code column
            $table->string('status')->default('active'); // Add status column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
          Schema::table('donations', function (Blueprint $table){
            $table->string('qr_code_path')->nullable(); // Restore if rolled back
            $table->dropColumn('status');
           
    });
}
};
