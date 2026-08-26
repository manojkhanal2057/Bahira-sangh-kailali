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
      Schema::create('grievances', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name')->nullable();
            $table->string('full_name')->nullable(); // Nullable because it can be anonymous
            $table->string('gender')->nullable();
            $table->integer('age')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('address')->nullable();
            $table->string('relationship')->nullable();

            // Checkboxes can have multiple values, so we store them as JSON
            $table->json('grievance_type')->nullable();

            $table->text('description'); // Making this required
            $table->date('incident_date')->nullable();
            $table->time('incident_time')->nullable();
            $table->string('incident_place')->nullable();
            $table->string('reported_before')->nullable(); // yes/no
            $table->text('desired_resolution')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::dropIfExists('grievances');
    }
};
