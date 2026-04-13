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
        Schema::create('books', function (Blueprint $table) {
            $table->uuid('id')->primary(); 
            $table->string('isbn')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('author');
            $table->string('publisher');
            $table->integer('publication_year')->check('publication_year > 1000 AND publication_year <= EXTRACT(YEAR FROM CURRENT_DATE)');
            $table->string('genre');
            $table->integer('total_copies')
                ->default(1)
                ->check("total_copies >= 0");
            $table->integer('available_copies')
                ->default(1)
                ->check("available_copies >= 0 AND available_copies <= total_copies");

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
        Schema::dropIfExists('books');
    }
};
