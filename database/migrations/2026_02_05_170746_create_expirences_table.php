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
        Schema::create('expirences', function (Blueprint $table) {
            $table->id();
            $table->string("companyName");
            $table->string("jobTitle");
            $table->text('jobDetails');
            $table->date("startAt")->nullable();
            $table->date("endAt")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expirences');
    }
};
