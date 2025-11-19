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
        Schema::create('categories', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('slug')->nullable();
            $table->foreignUlid('parent_id')->nullable()->constrained('categories')->cascadeOnDelete();
            $table->string('icon')->nullable();
            $table->text('image')->nullable();
            $table->enum('status',['active','inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
