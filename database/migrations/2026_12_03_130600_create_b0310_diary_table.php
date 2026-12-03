<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0310_diary', function (Blueprint $table) {
            $table->id();
            $table->string('witness_name');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->dateTime('happened_at')->nullable();
            $table->date('follow_up_on')->nullable();
            $table->text('entry_body')->nullable();
            $table->string('severity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0310_diary');
    }
};
