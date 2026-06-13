<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', ['bird', 'egg', 'feed', 'equipment', 'other']);
            $table->enum('bird_type', ['chicken', 'turkey', 'duck', 'quail', 'guinea_fowl', 'other'])->nullable();
            $table->enum('age_category', ['day_old', 'grower', 'layer', 'broiler', 'mature'])->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock_quantity')->default(0);
            $table->string('unit')->default('piece');
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->text('specifications')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};