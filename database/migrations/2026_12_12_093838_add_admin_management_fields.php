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
        Schema::table('users', function (Blueprint $table): void {
            $table->timestamp('banned_at')->nullable();
            $table->softDeletes();
        });
        Schema::table('posts', function (Blueprint $table): void {
            $table->unsignedBigInteger('view_count')->default(0);
            $table->string('body_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn(['view_count', 'body_image']));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['banned_at', 'deleted_at']));
    }
};
