<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grocery_weeks', function (Blueprint $table) {
            $table->id();
            $table->date('week_of')->nullable();
            $table->decimal('cap', 12, 2)->default(0);
            $table->decimal('shop_total', 12, 2)->default(0);
            $table->string('store');
            $table->boolean('over')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grocery_weeks');
    }
};
