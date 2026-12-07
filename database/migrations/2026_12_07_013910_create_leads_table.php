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
    Schema::create('leads', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('phone');
        $table->string('company_or_interest');
        $table->string('source')->default('WhatsApp');
        $table->string('stage')->default('New'); // New, Contacted, Quoted, Won, Lost
        $table->decimal('deal_value', 10, 2)->default(0);
        $table->string('assigned_to')->default('Aiman');
        $table->date('next_followup')->nullable();
        $table->timestamp('last_contacted_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
