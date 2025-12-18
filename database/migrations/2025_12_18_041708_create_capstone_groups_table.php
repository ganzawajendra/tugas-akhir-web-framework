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
        Schema::create('capstone_groups', function (Blueprint $table) {
            $table->id();
            $table->string('group_name');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('submittedAt')->nullable();

            // ID Leader
            $table->foreignId('leaderId')->nullable()->constrained('users')->onDelete('set null');
            // Foreign Key ke Use Cases
            $table->foreignId('useCaseId')->constrained('use_cases');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capstone_groups');
    }
};
