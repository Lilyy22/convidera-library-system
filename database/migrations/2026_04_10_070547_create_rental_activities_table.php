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
        Schema::create('rental_activities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('rental_id')
                  ->constrained('rentals')
                  ->onDelete('cascade');
            $table->string('event_type')
                  ->default('active')
                  ->check("event_type IN ('active', 'extended', 'returned', 'overdue')");
            $table->date('event_date')->default(DB::raw('CURRENT_DATE'));
            $table->text('notes')->nullable();

            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_activities');
    }
};
