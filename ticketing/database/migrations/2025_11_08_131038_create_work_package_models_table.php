<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('work_package_models', function (Blueprint $table) {
            $table->id();
            $table->string('work_package_code')->unique();
            $table->string('work_package_name');
            $table->text('work_package_description');
            $table->date('work_package_baseline_start_date');
            $table->date('work_package_baseline_end_date');
            $table->date('work_package_actual_start_date')->nullable();
            $table->date('work_package_actual_end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_package_models');
    }
};
