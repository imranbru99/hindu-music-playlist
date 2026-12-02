<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bhajan_songs', function (Blueprint $table) {
            $table->id();
            $table->string('song_title');
            $table->date('evening_on')->nullable();
            $table->string('raga_name');
            $table->string('leader_name');
            $table->unsignedInteger('order_no')->default(0);
            $table->boolean('rehearsed')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bhajan_songs');
    }
};
