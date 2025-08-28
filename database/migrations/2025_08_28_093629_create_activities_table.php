<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // activity title
            $table->text('description')->nullable(); // activity description
            $table->string('type')->nullable(); // activity type (optional)
            $table->unsignedBigInteger('user_id')->nullable(); // related user (optional)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
