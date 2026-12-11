<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['slides', 'brands'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('url')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('slides');
        Schema::dropIfExists('brands');
    }
};
