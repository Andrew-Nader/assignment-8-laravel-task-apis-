<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a paginated listing of books with optional search by title and filter by category.
     *
     * Bonus features:
     * - Search books by title (?search=... or ?title=...)
     * - Filter books by category (?category_id=... or ?category=...)
     * - Add pagination to the Books API (?page=... & ?per_page=...)
     */
    public function index(Request $request): JsonResponse
    {
        $query = Book::with('category');

        // Bonus: Search books by title
        $search = $request->query('search', $request->query('title'));
        if ($search !== null && trim((string) $search) !== '') {
            $query->where('title', 'like', '%' . trim((string) $search) . '%');
        }

        // Bonus: Filter books by category (by category_id or category name)
        $categoryFilter = $request->query('category_id', $request->query('category'));
        if ($categoryFilter !== null && trim((string) $categoryFilter) !== '') {
            $categoryFilter = trim((string) $categoryFilter);
            if (is_numeric($categoryFilter)) {
                $query->where('category_id', (int) $categoryFilter);
            } else {
                $query->whereHas('category', function ($q) use ($categoryFilter) {
                    $q->where('name', 'like', '%' . $categoryFilter . '%');
                });
            }
        }

        // Bonus: Pagination
        $perPage = (int) $request->query('per_page', 10);
        if ($perPage < 1) {
            $perPage = 10;
        }

        $books = $query->latest()->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Books retrieved successfully.',
            'data' => $books,
        ], 200);
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $book = Book::create($validated);
        $book->load('category');

        return response()->json([
            'status' => true,
            'message' => 'Book created successfully.',
            'data' => $book,
        ], 201);
    }

    /**
     * Display the specified book with its category.
     */
    public function show($id): JsonResponse
    {
        $book = Book::with('category')->find($id);

        if (! $book) {
            return response()->json([
                'status' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Book retrieved successfully.',
            'data' => $book,
        ], 200);
    }

    /**
     * Update the specified book in storage.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $book = Book::find($id);

        if (! $book) {
            return response()->json([
                'status' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $book->update($validated);
        $book->load('category');

        return response()->json([
            'status' => true,
            'message' => 'Book updated successfully.',
            'data' => $book,
        ], 200);
    }

    /**
     * Remove the specified book from storage.
     */
    public function destroy($id): JsonResponse
    {
        $book = Book::find($id);

        if (! $book) {
            return response()->json([
                'status' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Book deleted successfully.',
        ], 200);
    }
}
