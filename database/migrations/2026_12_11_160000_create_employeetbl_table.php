<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employeetbl')) {
            return;
        }

        Schema::create('employeetbl', function (Blueprint $table) {
            $table->unsignedInteger('empid', true);
            $table->string('employeename')->nullable();
            $table->string('code')->nullable()->unique();
            $table->string('gender')->nullable();
            $table->unsignedInteger('positionid')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employeetbl');
    }
};
