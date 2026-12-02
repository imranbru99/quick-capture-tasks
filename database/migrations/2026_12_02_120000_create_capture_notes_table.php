<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capture_notes', function (Blueprint $table) {
            $table->id();
            $table->string('raw');
            $table->string('source');
            $table->boolean('processed')->default(false);
            $table->text('sort_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capture_notes');
    }
};
