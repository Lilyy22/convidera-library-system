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
        Schema::create('rentals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->foreignUuid('book_id')->constrained('books')->onDelete('restrict');

            $table->date('rent_date')->default(DB::raw('CURRENT_DATE'));
            $table->date('due_date');
            $table->date('return_date')->nullable();
            $table->string('status')
                  ->default('active')
                  ->check("status IN ('active', 'extended', 'returned', 'overdue')");
            $table->integer('extensions_count')
                  ->default(0)
                  ->check("extensions_count >= 0");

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
        Schema::dropIfExists('rentals');
    }
};
