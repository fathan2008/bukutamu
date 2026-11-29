<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('organization')->nullable();
            $table->string('phone');
            $table->string('signature_path')->nullable();
            $table->timestamp('consent_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['phone']);
            $table->index(['name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
