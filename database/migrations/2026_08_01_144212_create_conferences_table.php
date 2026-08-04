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
        Schema::create('conferences', function (Blueprint $table) {
            $table->id();
            $table->string('cfp_id')->unique();
            $table->string('title');
            $table->string('location');
            $table->text('description');
            $table->string('url');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('cfp_start_date');
            $table->date('cfp_end_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conferences');
    }
};
