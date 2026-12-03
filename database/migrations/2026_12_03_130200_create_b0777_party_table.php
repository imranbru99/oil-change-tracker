<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0777_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('contact_name');
            $table->string('priority_band');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->dateTime('window_start')->nullable();
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0777_party');
    }
};
