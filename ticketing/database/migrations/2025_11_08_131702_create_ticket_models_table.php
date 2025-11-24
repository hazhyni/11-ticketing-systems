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
        Schema::create('ticket_models', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->string('ticket_title');
            $table->text('ticket_description');
            $table->date('ticket_due');
            $table->boolean('has_safety_impact')->default(false);
            $table->decimal('cost_estimate', 14, 2)->default(0);
            $table->date('started_date');
            $table->date('resolved_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_models');
    }
};
