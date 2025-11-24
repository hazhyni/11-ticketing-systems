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
        Schema::create('project_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('currency_id')
                ->constrained('currencies') // foreign key ke currencies.id
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('project_code')->unique();
            $table->string('project_name');
            $table->string('project_description')->nullable();
            $table->string('project_status')->nullable();
            $table->string('project_type')->nullable();
            $table->datetime('project_start_date');
            $table->datetime('project_end_date');
            $table->string('project_budget');
            $table->string('project_manager');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_models');
    }
};
