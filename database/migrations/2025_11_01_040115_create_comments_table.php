<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->integer(column: 'post_id');
            $table->integer(column: 'user_id');
            $table->integer(column: 'parent_id')->default(value: 0);
            $table->text(column: 'content');
            $table->enum('status', allowed: ['pending', 'approved', 'rejected'])->default(value: 'pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
