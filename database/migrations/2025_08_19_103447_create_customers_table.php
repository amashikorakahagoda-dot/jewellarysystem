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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('customer_number')->unique();
            $table->integer('purchases')->default(0);
            $table->decimal('total_spent', 10, 2)->default(0.00);
            $table->date('last_purchase')->nullable();
            $table->timestamps();
            $table->softDeletes(); // For soft deleting customers
            
            // Indexes for better performance
            $table->index(['email']);
            $table->index(['customer_number']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};