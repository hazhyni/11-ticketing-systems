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
        Schema::create('ticket_s_l_a_policies', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_response_time')->nullable();
            $table->string('ticket_resolution_time')->nullable();
            $table->string('ticket_is_change_request')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_s_l_a_policies');
    }
};
