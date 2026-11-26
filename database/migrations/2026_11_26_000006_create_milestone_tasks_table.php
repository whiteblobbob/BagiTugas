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
        Schema::create('milestone_tasks', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('milestone_user_id')->constrained('milestone_user')->cascadeOnDelete();
            $table->string('name');
            $table->string('status')->default('TODO');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milestone_tasks');
    }
};
