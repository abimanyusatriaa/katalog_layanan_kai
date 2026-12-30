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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->enum('status', ['Development', 'Production', 'Archived'])->default('Development');
            $table->text('description')->nullable();
            $table->text('customer')->nullable();
            $table->text('output')->nullable();
            $table->string('service_hour')->nullable();
            $table->text('performance_standard')->nullable();
            $table->string('owner_department', 100)->nullable();
            $table->string('owner_division', 100)->nullable();
            $table->string('person_in_charge', 150)->nullable();
            $table->text('interested_parties')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
