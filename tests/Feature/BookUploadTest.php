<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function test_can_create_book_with_cover_image(): void
    {
        Storage::fake('public');

        $admin = User::firstWhere('role', 'admin') ?: User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        $this->actingAs($admin);

        $category = Category::create([
            'name' => 'Test Category',
            'description' => 'test',
        ]);

        $file = UploadedFile::fake()->image('cover.jpg', 100, 100)->size(500);

        $response = $this->post(route('books.store'), [
            'category_id' => $category->id,
            'title' => 'Test Book',
            'isbn' => 'TEST-ISBN-001',
            'author' => 'Test Author',
            'publisher' => 'Test Publisher',
            'stock' => 5,
            'description' => 'desc',
            'cover_image' => $file,
        ]);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', ['title' => 'Test Book']);
    }
}