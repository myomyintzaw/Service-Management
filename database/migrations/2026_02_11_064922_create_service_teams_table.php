<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('man_power')->nullable(); // number of people
            $table->integer('max_job_counts')->nullable(); // maximum concurrent jobs
            $table->string('contact_person')->nullable();
            $table->string('contact_phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_teams');
    }
};
