<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shul_rows', function (Blueprint $table) {
            $table->id();
            $table->string('shul_name');
            $table->string('rabbi_name');
            $table->string('nusach');
            $table->string('phone_no');
            $table->string('city_name');
            $table->boolean('member')->default(false);
            $table->date('updated_on')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shul_rows');
    }
};
