# Ruang Lampu Website API

Laravel API for managing projects, workers, and the workers assigned to each
project. The application also includes authentication endpoints provided by
Laravel Breeze and Sanctum.

## Requirements

- PHP 8.3 or newer
- Composer
- SQLite, or another database supported by Laravel

## Installation

Clone the repository, install the PHP dependencies, and create the application
environment:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

The default configuration uses SQLite. Make sure the database file exists,
then run the migrations:

```bash
touch database/database.sqlite
php artisan migrate
```

Start the local server:

```bash
php artisan serve
```

The API is available at `http://localhost:8000/api`.

## Configuration

The most important environment variables are:

```dotenv
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

When using the default SQLite setup, update `DB_DATABASE` only if Laravel does
not automatically resolve the project database file.

## Application Structure

| Location | Purpose |
| --- | --- |
| `app/Http/Controllers` | API and authentication controllers |
| `app/Http/Requests` | Request validation classes |
| `app/Models` | Eloquent models and relationships |
| `app/Services` | Project, worker, and assignment operations |
| `database/migrations` | Database schema |
| `database/factories` | Test data factories |
| `routes/api.php` | API routes |
| `routes/auth.php` | Authentication routes |
| `tests/Feature` | HTTP and feature tests |

## API

Unless noted otherwise, successful API responses use this structure:

```json
{
  "success": true,
  "data": {}
}
```

Validation failures return Laravel's standard `422 Unprocessable Entity`
response.

### Projects

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/projects` | List projects |
| `POST` | `/api/projects` | Create a project |
| `GET` | `/api/projects/{project}` | Get one project |
| `PUT/PATCH` | `/api/projects/{project}` | Update a project |
| `DELETE` | `/api/projects/{project}` | Delete a project |

Create project request:

```json
{
  "name": "Website redesign",
  "client_name": "Example Client",
  "deadline": "2026-12-31",
  "status": "planning"
}
```

Validation rules:

- `name`: required string when creating; string when updating
- `client_name`: required string when creating; string when updating
- `deadline`: required date when creating; date when updating
- `status`: optional on create and update; one of `planning`, `implementing`,
  or `finished`

### Workers

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/workers` | List workers |
| `POST` | `/api/workers` | Create a worker |
| `GET` | `/api/workers/{worker}` | Get one worker |
| `PUT/PATCH` | `/api/workers/{worker}` | Update a worker |
| `DELETE` | `/api/workers/{worker}` | Delete a worker |

Create or update worker request:

```json
{
  "name": "Alex Worker"
}
```

The `name` field is required when creating a worker and must be a string when
updating one.

### Project-worker assignments

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/projects/{project}/workers` | List workers assigned to a project |
| `POST` | `/api/projects/{project}/workers` | Assign a worker to a project |
| `DELETE` | `/api/projects/{project}/workers/{worker}` | Remove a worker assignment |

Assign a worker request:

```json
{
  "worker_id": 1
}
```

Both the project route parameter and `worker_id` must reference existing
records.

## Authentication

Authentication routes are defined in `routes/auth.php`:

| Method | Endpoint | Description |
| --- | --- | --- |
| `POST` | `/register` | Register a user |
| `POST` | `/login` | Log in |
| `POST` | `/logout` | Log out |
| `POST` | `/forgot-password` | Request a password reset |
| `POST` | `/reset-password` | Reset a password |
| `GET` | `/verify-email/{id}/{hash}` | Verify an email address |
| `POST` | `/email/verification-notification` | Resend verification email |
| `GET` | `/api/user` | Return the authenticated API user |

The `/api/user` endpoint requires `auth:sanctum`. Use the authentication
mechanism configured for the environment when calling protected endpoints.

## Testing

Run the complete test suite:

```bash
php artisan test --compact
```

The project uses Pest with Laravel's feature-test support. Tests use the
SQLite test database and refresh the database between feature tests.

## Useful Commands

```bash
# List registered routes
php artisan route:list

# Run migrations
php artisan migrate

# Reset and rerun migrations
php artisan migrate:fresh

# Format changed PHP files
vendor/bin/pint --dirty --format agent
```

## License

This project is open-sourced under the MIT license.
