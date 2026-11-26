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
        Schema::create('milestone_user', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('milestone_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('project_user_id')->constrained('project_user')->cascadeOnDelete();
            $table->foreignUlid('role_id')->constrained()->cascadeOnDelete();

            $table->unique(['milestone_id', 'role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milestone_user');
    }
};
