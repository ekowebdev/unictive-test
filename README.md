# Unictive Fullstack Test - User & Hobbies Management

A Laravel 13 application with a Web Dashboard and REST API for managing users and their hobbies.

## Features

### Web Dashboard
- Session-based Authentication.
- User CRUD with One-to-Many Hobbies relationship.
- Responsive UI using Tailwind CSS v4.
- Custom confirmation modals and interactive login page.

### REST API
- JWT Authentication via Laravel Passport.
- Full CRUD endpoints and Refresh Token support.
- HATEOAS-style pagination responses.
- Postman Collection and Environment included in `postman/`.

## Installation

1. **Install Dependencies**
   ```bash
   composer install && npm install
   ```

2. **Environment & Keys**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan passport:install
   ```

3. **Database**
   ```bash
   php artisan migrate --seed
   ```

4. **Run Application**
   ```bash
   php artisan serve
   npm run dev
   ```

## Demo Accounts
- **User 1**: `john@example.com` / `password`
- **User 2**: `jane@example.com` / `password`

## API Endpoints
Base URL: `http://127.0.0.1:8000/api`
- `POST /login`
- `POST /refresh`
- `GET /users` (Paginated)
- `POST /users`
- `PUT /users/{id}`
- `DELETE /users/{id}`
