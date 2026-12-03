# Assignment 8 - Laravel APIs (Simple Library Management System)

A RESTful API built with **Laravel**, **MySQL**, **Eloquent ORM**, and **Laravel Sanctum** for authentication, allowing users to register, log in, and manage categories and books.

---

## ✅ Implemented Features

### 1. Authentication (Laravel Sanctum)
- **Register:** `POST /api/register`
- **Login:** `POST /api/login`
- **Get User Profile:** `GET /api/profile` (Protected by `auth:sanctum`)
- **Logout:** `POST /api/logout` (Protected by `auth:sanctum`)

### 2. Categories CRUD (Protected by `auth:sanctum`)
- Fields: `name`, `description`
- **List Categories:** `GET /api/categories`
- **Create Category:** `POST /api/categories`
- **Get Single Category:** `GET /api/categories/{id}`
- **Update Category:** `PUT /api/categories/{id}`
- **Delete Category:** `DELETE /api/categories/{id}`

### 3. Books CRUD (Protected by `auth:sanctum`)
- Fields: `title`, `author`, `price`, `category_id`
- **List Books (Paginated):** `GET /api/books`
- **Create Book:** `POST /api/books`
- **Get Single Book:** `GET /api/books/{id}`
- **Update Book:** `PUT /api/books/{id}`
- **Delete Book:** `DELETE /api/books/{id}`

### 4. Relationships
- **Category Model:** `hasMany(Book::class)` (One Category has many Books)
- **Book Model:** `belongsTo(Category::class)` (Each Book belongs to one Category)

### 5. Bonus Features (All Implemented)
- **Search books by title:** `GET /api/books?search=Clean` (or `?title=Clean`)
- **Pagination on Books API:** `GET /api/books?page=1&per_page=10`
- **Filter books by category:** `GET /api/books?category_id=1` (or `?category=Programming`)

---

## 🚀 How to Run & Test in Postman

1. Start the server:
   ```bash
   php artisan serve
   ```
2. Import [`Library_Management_API.postman_collection.json`](./Library_Management_API.postman_collection.json) into **Postman**.
3. Run **Register** or **Login** (`admin@library.com` / `password123`); the collection automatically saves the Bearer token into `{{token}}` for all protected Categories and Books endpoints.
