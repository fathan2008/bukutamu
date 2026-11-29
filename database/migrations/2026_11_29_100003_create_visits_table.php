<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained('visitors')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('staffs')->cascadeOnDelete();
            $table->foreignId('visit_category_id')->constrained('visit_categories')->cascadeOnDelete();
            $table->string('visit_number')->unique();
            $table->string('qr_token')->unique();
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->enum('status', ['checked_in', 'checked_out', 'cancelled'])->default('checked_in');
            $table->text('purpose')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['visitor_id']);
            $table->index(['staff_id']);
            $table->index(['visit_category_id']);
            $table->index(['visit_number']);
            $table->index(['qr_token']);
            $table->index(['status']);
            $table->index(['check_in_at']);
            $table->index(['check_out_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
