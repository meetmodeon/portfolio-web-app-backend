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
        Schema::create('bios', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->text('short_desc');
            $table->string('address');
            $table->json('social_links');
            $table->string('bioImage')->default("default.jpg");
            $table->string('aboutImage')->default("about.jpg");
            $table->text('desc');
            $table->timestamps();
        });
      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bios');
        
    }
};
