# DevBlog - Laravel Blog with REST API

A full-featured blog application with admin panel and REST API built with Laravel.

## Features
- Public blog with category filtering
- User Authentication
- Admin Panel (Create/Edit/Delete posts)
- REST API endpoints for posts & categories
- Draft / Published post status
- Responsive Bootstrap 5 design

## Tech Stack
- **Backend:** PHP 8.1+, Laravel 10
- **Frontend:** Blade Templates, Bootstrap 5
- **Database:** MySQL
- **API:** RESTful JSON API

## Setup Instructions

```bash
git clone <your-repo-url>
cd devblog
composer install
cp .env.example .env
# Configure DB in .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## REST API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /api/posts | Get all published posts |
| GET | /api/posts/{slug} | Get single post |
| GET | /api/categories | Get all categories |

### Example Response - GET /api/posts
```json
{
  "success": true,
  "data": [...],
  "meta": { "current_page": 1, "last_page": 3, "total": 25 }
}
```

## Database Design
- **users** - id, name, email, password
- **categories** - id, name, slug
- **posts** - id, user_id, category_id, title, slug, excerpt, body, status, published_at

## Key Concepts Used
- Eloquent Relationships (hasMany, belongsTo)
- Route Grouping with Prefix & Middleware
- REST API with JSON responses
- Blade Templating with layouts
- Query Scopes
- Form Validation
