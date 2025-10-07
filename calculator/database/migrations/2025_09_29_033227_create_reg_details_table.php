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
        Schema::create('reg_details', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('bDay');
            $table->string('gender');
            $table->integer('age');
            $table->boolean('married');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reg_details');
    }
};
