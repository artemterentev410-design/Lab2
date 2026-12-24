<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('car_order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('car_id')->constrained()->restrictOnDelete();
            $table->decimal('price', 14, 2);
            $table->timestamps();
            $table->unique(['order_id', 'car_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('car_order'); }
};
