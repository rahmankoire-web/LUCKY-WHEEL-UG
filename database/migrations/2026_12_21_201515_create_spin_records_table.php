<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('spin_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('spin_cost')->default(100);
            $table->unsignedBigInteger('reward')->default(0);
            $table->string('result', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spin_records');
    }
};
