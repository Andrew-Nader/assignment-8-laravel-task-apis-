<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LibraryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_sanctum_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'user' => ['id', 'name', 'email'],
                'token',
            ]);

        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }

    public function test_user_can_login_get_profile_and_logout(): void
    {
        $user = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'jane@example.com',
            'password' => 'secret123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['status', 'message', 'user', 'token']);

        $token = $loginResponse->json('token');

        $profileResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/profile');

        $profileResponse->assertStatus(200)
            ->assertJsonPath('user.email', 'jane@example.com');

        $logoutResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/logout');

        $logoutResponse->assertStatus(200)
            ->assertJsonPath('status', true);
    }

    public function test_categories_and_books_routes_are_protected_by_auth_sanctum(): void
    {
        $this->getJson('/api/categories')->assertStatus(401);
        $this->postJson('/api/categories', [])->assertStatus(401);
        $this->getJson('/api/books')->assertStatus(401);
        $this->postJson('/api/books', [])->assertStatus(401);
    }

    public function test_categories_crud_operations_and_validation(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Validation failure
        $this->postJson('/api/categories', [])->assertStatus(422);

        // Create Category
        $createResponse = $this->postJson('/api/categories', [
            'name' => 'Programming',
            'description' => 'Programming and software architecture books.',
        ]);
        $createResponse->assertStatus(201)
            ->assertJsonPath('data.name', 'Programming');

        $categoryId = $createResponse->json('data.id');

        // Read all Categories
        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Read single Category
        $this->getJson("/api/categories/{$categoryId}")
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Programming');

        // Update Category
        $this->putJson("/api/categories/{$categoryId}", [
            'name' => 'Software Engineering',
            'description' => 'Updated description',
        ])->assertStatus(200)
            ->assertJsonPath('data.name', 'Software Engineering');

        // Delete Category
        $this->deleteJson("/api/categories/{$categoryId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('categories', ['id' => $categoryId]);
    }

    public function test_books_crud_operations_relationships_and_validation(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $category = Category::create([
            'name' => 'Science',
            'description' => 'Science books',
        ]);

        // Validation failure
        $this->postJson('/api/books', [])->assertStatus(422);

        // Create Book
        $createResponse = $this->postJson('/api/books', [
            'title' => 'A Brief History of Time',
            'author' => 'Stephen Hawking',
            'price' => 29.99,
            'category_id' => $category->id,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.title', 'A Brief History of Time')
            ->assertJsonPath('data.category.name', 'Science');

        $bookId = $createResponse->json('data.id');

        // Relationship check: Category hasMany Books & Book belongsTo Category
        $this->assertCount(1, $category->fresh()->books);
        $this->assertEquals($category->id, Book::find($bookId)->category->id);

        // Read single Book
        $this->getJson("/api/books/{$bookId}")
            ->assertStatus(200)
            ->assertJsonPath('data.author', 'Stephen Hawking');

        // Update Book
        $this->putJson("/api/books/{$bookId}", [
            'title' => 'The Universe in a Nutshell',
            'author' => 'Stephen Hawking',
            'price' => 35.00,
            'category_id' => $category->id,
        ])->assertStatus(200)
            ->assertJsonPath('data.title', 'The Universe in a Nutshell');

        // Delete Book
        $this->deleteJson("/api/books/{$bookId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('books', ['id' => $bookId]);
    }

    public function test_bonus_search_pagination_and_filter_on_books_api(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $cat1 = Category::create(['name' => 'Programming', 'description' => 'Tech']);
        $cat2 = Category::create(['name' => 'History', 'description' => 'History']);

        Book::create(['title' => 'Clean Code', 'author' => 'Robert Martin', 'price' => 40, 'category_id' => $cat1->id]);
        Book::create(['title' => 'Clean Architecture', 'author' => 'Robert Martin', 'price' => 45, 'category_id' => $cat1->id]);
        Book::create(['title' => 'World History', 'author' => 'Arthur Doe', 'price' => 25, 'category_id' => $cat2->id]);

        // Bonus 1: Search books by title
        $searchResponse = $this->getJson('/api/books?search=Clean');
        $searchResponse->assertStatus(200)
            ->assertJsonCount(2, 'data.data');

        // Bonus 2: Pagination
        $paginatedResponse = $this->getJson('/api/books?per_page=2');
        $paginatedResponse->assertStatus(200)
            ->assertJsonPath('data.per_page', 2)
            ->assertJsonPath('data.total', 3)
            ->assertJsonCount(2, 'data.data');

        // Bonus 3: Filter books by category
        $filterResponse = $this->getJson("/api/books?category_id={$cat2->id}");
        $filterResponse->assertStatus(200)
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.title', 'World History');
    }
}
