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
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');  /*treat this as variable definition*/
            $table->text('description')->nullable(true);
            $table->unsignedInteger('price');
            $table->string('category'); /*was told to not use enum here since its gonna be awkward, will make judgement later */
            $table->string('condition');
            $table->string('location')->nullable(true);
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
