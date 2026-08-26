<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('donations', function (Blueprint $table) {
        $table->bigIncrements('id');

        // Donor Information
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email')->nullable();
        $table->text('message')->nullable();

        // Donation Info
        $table->decimal('amount', 10, 2)->nullable();
        $table->string('receipt_path')->nullable();   
        $table->string('qr_code_path')->nullable();  

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
