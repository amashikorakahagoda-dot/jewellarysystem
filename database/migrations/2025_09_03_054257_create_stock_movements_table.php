<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_item_id');
            $table->string('movement_type'); // 'in', 'out', 'adjustment'
            $table->integer('quantity'); // positive for in, negative for out
            $table->string('type'); // e.g., 'in', 'out', 'sale', 'damage', etc.
            $table->integer('previous_stock');
            $table->integer('new_stock');
            $table->string('reason')->nullable(); // 'new_item', 'item_deleted', 'stock_updated', etc.
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('inventory_item_id')->references('id')->on('inventory_items')->onDelete('cascade');
            $table->index(['created_at', 'movement_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
};