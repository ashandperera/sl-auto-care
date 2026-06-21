<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->index(); // workshop|exterior|interior|engine_bay|before_and_after|completed_work
            $table->string('image_path')->nullable();
            $table->string('thumbnail_path')->nullable();
            $table->string('alt_text');
            $table->string('caption')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};
