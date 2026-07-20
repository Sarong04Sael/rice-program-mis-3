<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_duplicate_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')
                  ->constrained()->onDelete('cascade');
            $table->foreignId('matched_farmer_id')
                  ->nullable()
                  ->constrained('farmers')->onDelete('set null');
            $table->enum('confidence', ['high','medium','low','none'])
                  ->default('none');
            $table->text('reason')->nullable();
            $table->boolean('is_duplicate')->default(false);
            $table->boolean('resolved')->default(false);
            $table->foreignId('resolved_by')
                  ->nullable()
                  ->constrained('users')->onDelete('set null');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_duplicate_logs');
    }
};