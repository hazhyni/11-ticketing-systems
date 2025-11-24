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
        Schema::create('vendor_models', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code')->unique();
            $table->string('vendor_tax_id')->unique()->nullable();
            $table->string('vendor_name');
            $table->text('vendor_address');
            $table->string('vendor_contact_person');
            $table->string('vendor_email');
            $table->string('vendor_phone');
            $table->boolean('vendor_status')->default(true);
            $table->date('contract_date');
            $table->date('expiry_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
