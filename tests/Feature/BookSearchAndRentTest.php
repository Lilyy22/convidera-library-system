<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use Tests\TestCase;

/**
 * Exercises authenticated book listing with the `search` filter and creating a rental.
 * Uses Sanctum::actingAs so the request matches production (auth:sanctum) without juggling tokens.
 */
#[RequiresPhpExtension('pdo_sqlite')]
class BookSearchAndRentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_user_can_search_books_and_rent_one(): void
    {
        $staff = User::factory()->staff()->create();
        $borrower = User::factory()->user()->create();

        $uniqueTitle = 'CONV_UNIQUE_BOOK_TITLE_'.uniqid('', true);

        $book = Book::factory()->create([
            'created_by' => $staff->id,
            'title' => $uniqueTitle,
            'author' => 'Convidra Search Author',
            'available_copies' => 2,
            'total_copies' => 2,
        ]);

        Sanctum::actingAs($borrower);

        $listResponse = $this->getJson('/api/books?search='.rawurlencode($uniqueTitle));

        $listResponse->assertOk()
            ->assertJsonFragment(['id' => $book->id, 'title' => $uniqueTitle]);

        $rentResponse = $this->postJson('/api/rentals', [
            'book_id' => $book->id,
            'due_date' => now()->addDays(14)->toDateString(),
        ]);

        $rentResponse->assertCreated()
            ->assertJsonPath('data.book_id', $book->id)
            ->assertJsonPath('data.user_id', $borrower->id)
            ->assertJsonPath('data.status', 'active');

        $this->assertDatabaseHas('rentals', [
            'user_id' => $borrower->id,
            'book_id' => $book->id,
            'status' => 'active',
        ]);

        $book->refresh();
        $this->assertSame(1, $book->available_copies);
    }
}
