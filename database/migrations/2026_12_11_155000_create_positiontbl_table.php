<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('positiontbl')) {
            return;
        }

        Schema::create('positiontbl', function (Blueprint $table) {
            $table->unsignedInteger('positionid', true);
            $table->string('position_name')->nullable();
            $table->integer('depid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positiontbl');
    }
};
