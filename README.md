# BagiTugas

BagiTugas is a Laravel application for managing client projects and assigning people to them. It provides a JSON API for a separate frontend and a Filament admin panel for managing projects, users, and project membership. Projects track a client, budget, deadline, and delivery status; each assignment can include a job description and project lead flag.

This README describes the implementation in this repository, including differences between the API and admin panel and the configuration gaps that affect setup.

## Contents

- [Features and workflow](#features-and-workflow)
- [Stack and requirements](#stack-and-requirements)
- [Local setup](#local-setup)
- [Configuration](#configuration)
- [Roles and permissions](#roles-and-permissions)
- [Admin panel and dashboard](#admin-panel-and-dashboard)
- [Authentication](#authentication)
- [API reference](#api-reference)
- [Data model](#data-model)
- [Code structure](#code-structure)
- [Tests and maintenance](#tests-and-maintenance)
- [Current limitations](#current-limitations)
- [License](#license)

## Features and workflow

1. A manager creates user accounts and projects with a name, client, integer budget, and deadline.
2. A manager assigns existing users to a project, optionally adding `jobdesk` and `is_project_lead` values to their membership.
3. A user with the `project_lead` role and a lead assignment can update or delete that project and manage its workers. Other assigned users can read the project and worker list through the API.
4. Projects use the API statuses `planning`, `implementing`, and `finished`. The API does not enforce a transition order.
5. The admin panel provides project and user forms, detail pages, searchable tables, membership actions, and dashboard statistics and charts.

Public registration creates a `frontend` user and starts a session. Managers can subsequently change that user's role. A project lead flag alone does not grant editing rights: the user's role must also be `project_lead`.

## Stack and requirements

| Component | Version or purpose |
| --- | --- |
| PHP | Project runtime: PHP 8.5; `composer.json` declares `^8.3`, but the locked dependency set requires PHP 8.4.1 or newer |
| Laravel | 13.x; locked at 13.30.1 |
| Filament | 5.x; locked at 5.8.4; admin resources and widgets |
| Laravel Sanctum | 4.x; locked at 4.3.3; stateful API authentication |
| Laravel Breeze | 2.x; authentication controller scaffolding |
| Laravel Trend | 0.5.0; monthly project and budget aggregates |
| Pest | 5.x; locked at 5.1.3; unit and feature tests |
| Laravel Pint | PHP formatting |
| Laravel Pail / Pao | Log viewing and development process management |
| Laravel Boost | Development tools and framework guidance |
| Composer | PHP dependency installation |
| Database | SQLite by default; configurations also exist for MySQL, MariaDB, PostgreSQL, and SQL Server |

Use PHP 8.5 with the extensions required by Composer and your selected database driver. The default database and test setup need PDO SQLite. Alternative databases have configuration entries but should be tested before use.

There is no separate frontend application or `package.json` in this checkout. The empty `package-lock.json` does not define a JavaScript build. The Filament interface uses package-provided assets.

## Local setup

From the repository root, install the locked dependencies and create your environment file:

```bash
composer install
cp .env.example .env
php artisan key:generate --no-interaction
```

Keep an existing `.env` when updating an installation. Review its database settings before running migrations. For a fresh SQLite installation:

```bash
touch database/database.sqlite
php artisan migrate --no-interaction
```

Start the development server:

```bash
php artisan serve --no-interaction
```

Use the address printed by the server with these paths:

| Path | Purpose |
| --- | --- |
| `/` | JSON response containing the Laravel version |
| `/up` | Framework health endpoint |
| `/admin/login` | Filament login |
| `/admin` | Authenticated dashboard |
| `/admin/projects` | Project administration |
| `/admin/users` | User administration, restricted by the user policy |
| `/api` | Prefix for the API endpoints below; no API index route |

The application currently forces generated URLs to HTTPS in `AppServiceProvider`. Use an HTTPS-capable local host when following generated links, or account for this behavior when using the HTTP development server.

### First manager account

There is no automatic manager account. Register through `/register` using the session and CSRF flow below, then promote that account from a trusted local shell. Replace the email with the account you registered:

```bash
php artisan tinker --no-interaction --execute 'App\Models\User::where("email", "your-email@example.com")->firstOrFail()->update(["role" => "manager"]);'
```

This changes the role of an existing account; it does not create another user. Use the registered password at `/admin/login`. Panel access currently works only when `APP_ENV=local`; see [current limitations](#current-limitations) for production access.

### Optional sample data

```bash
php artisan db:seed --no-interaction
```

The seeder creates only `Test User` with email `test@example.com`, password `password`, and role `user`. That factory role has no manager or lead privileges and is outside the API's accepted role values. The seeder creates no projects or memberships and is intended for disposable development databases. Running it again can fail on the unique email constraint.

### Development scripts

`composer run dev` invokes `php artisan dev`, which currently runs the server, queue listener, and Pail log viewer. Run `php artisan dev:list --no-interaction` to inspect the registered processes.

Use the manual setup above for this checkout. `composer run setup` installs dependencies, generates a key, and migrates, but then calls `npm install` and `npm run build`; those npm steps cannot build this repository without a `package.json`.

## Configuration

Start with [.env.example](.env.example). Application-specific settings live in [config](config) and [bootstrap/app.php](bootstrap/app.php).

| Setting | Current default or effect |
| --- | --- |
| `APP_NAME` | Defaults to `Laravel`; the admin brand is separately set to `BagiTugas` |
| `APP_ENV`, `APP_DEBUG`, `APP_URL`, `APP_KEY` | Environment, error detail, application base URL, and encryption key |
| `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE` | Default to `en`, `en`, and `en_US`; application timezone is fixed to `UTC` in `config/app.php` |
| `DB_CONNECTION` | `sqlite`; the default file is `database/database.sqlite` |
| `DB_DATABASE` | Optional absolute SQLite path, or database name for another driver |
| `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_URL` | Connection settings when using an external database |
| `FRONTEND_URL` | Allowed CORS origin; defaults to localhost on port 3000; not included in `.env.example` |
| `SANCTUM_STATEFUL_DOMAINS` | Comma-separated frontend hosts, including ports where needed, allowed to use session authentication |
| `SESSION_DRIVER`, `SESSION_LIFETIME` | `database`, 120 minutes |
| `SESSION_DOMAIN`, `SESSION_SECURE_COOKIE`, `SESSION_SAME_SITE` | Cookie settings for the chosen frontend/backend deployment |
| `CACHE_STORE`, `QUEUE_CONNECTION` | Both default to `database`; migrations create the supporting tables |
| `MAIL_MAILER` | `log`; messages go to application logs instead of being delivered |
| `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Configure actual mail delivery for password resets and verification notifications |
| `LOG_CHANNEL`, `LOG_STACK`, `LOG_LEVEL` | Default to `stack`, `single`, and `debug` |
| `FILESYSTEM_DISK` | `local`; public and S3 disk configurations also exist |

CORS permits all paths, methods, and headers for the configured frontend origin and supports credentials. Sanctum's defaults include common local hosts and incorporate the application URL and the host from `FRONTEND_URL`. Match these settings to the actual browser origin.

Password reset links and successful verification redirects read `config('app.frontend_url')`, but `config/app.php` currently does not define that key. Setting `FRONTEND_URL` alone only configures the places that read the environment variable directly; it does not complete those redirect URLs.

## Roles and permissions

The following rules describe the API and model policies:

| Role | List/read projects and workers | Create projects | Update/delete projects and assign/remove workers | Manage users |
| --- | --- | --- | --- | --- |
| `manager` | All projects | Yes | All projects | Yes |
| `project_lead` | Assigned projects | No | Assigned projects with `is_project_lead=true` | No |
| `frontend` | Assigned projects | No | No | No |
| `backend` | Assigned projects | No | No | No |
| `ui_ux` | Assigned projects | No | No | No |
| `null` or another stored role | Assigned projects | No | No | No |

Every `/api` endpoint requires authentication. User CRUD is manager-only. Non-managers receive only their assigned projects from `GET /api/projects`; attempting to read an existing unassigned project returns a forbidden response. `/api/user` returns the current user's own account regardless of role.

The API accepts `null` or an omitted role when a manager creates a user. Public registration always assigns `frontend`, ignoring any submitted role. The admin forms use text inputs with role suggestions, so their validation differs from the API.

The admin project resource and widgets do not apply the API's assignment filter. Do not assume that the API visibility rules also scope admin lists or dashboard totals.

## Admin panel and dashboard

The panel uses the BagiTugas name, Plus Jakarta Sans font, and an amber primary color. Its login uses the application's user accounts.

- Project pages list, create, view, and edit records. Forms contain name, client, budget, status, and deadline. Detail pages also show creation and update timestamps. The main table searches name and status and offers optional timestamp columns, view/edit actions, and a configured bulk delete action.
- User pages list, create, view, and edit accounts. Forms include name, nullable role, email, password, and a multiple-project selector. Password is required on creation; a blank password during editing is omitted from the saved data. Tables show names, roles, related projects, and optional timestamps.
- Each project's workers relation manager has name/password/email/role fields plus `jobdesk` and `is_project_lead`. It configures create, attach, view, edit, detach, delete, bulk detach, and bulk delete actions, subject to Filament authorization and page mode. Detach removes membership; delete removes the user account itself.

The registered dashboard widgets calculate:

| Widget label | Actual calculation |
| --- | --- |
| Active Projects | Count of all projects, including finished ones |
| Income | Sum of all project budgets, displayed with `Rp` and an abbreviated number |
| Project Monthly Chart | Projects created per month in the current calendar year |
| Income Monthly Chart | Sum of project budgets grouped by creation month in the current calendar year |
| Upcoming Projects | A searchable project table with a sortable deadline column; no upcoming-only filter or default deadline order |

Both monthly charts are line charts with January through December labels. These widgets query all projects. Budget totals represent stored budgets; the app has no invoice, payment, expense, or revenue-recognition records.

## Authentication

Authentication uses sessions and cookies. Sanctum's stateful middleware is prepended to the API middleware group, and all API routes use `auth:sanctum`. The application does not issue API tokens, and `User` does not include `HasApiTokens`.

For a browser frontend:

1. Request `GET /sanctum/csrf-cookie` with credentials enabled.
2. Send `POST /login` or `POST /register` with credentials enabled and the decoded `XSRF-TOKEN` cookie as the `X-XSRF-TOKEN` header. Configure the HTTP client to maintain this header for subsequent state-changing requests.
3. Send session cookies on API requests, with `Accept: application/json` and the appropriate `Origin` or `Referer` for stateful API handling.
4. Send `POST /logout` with the same session and CSRF handling to end the session.

| Method | Path | Access and response |
| --- | --- | --- |
| `GET` | `/sanctum/csrf-cookie` | Initializes CSRF cookies; `204` |
| `POST` | `/register` | Guest; `name`, lowercase unique `email`, `password`, `password_confirmation`; logs in as `frontend`; `204` |
| `POST` | `/login` | Guest; `email`, `password`, optional `remember`; regenerates the session; `204` |
| `POST` | `/logout` | Authenticated; invalidates the session and regenerates the CSRF token; `204` |
| `POST` | `/forgot-password` | Guest; `email`; sends a reset notification and returns a JSON `status` message |
| `POST` | `/reset-password` | Guest; `token`, `email`, `password`, `password_confirmation`; returns a JSON `status` message |
| `GET` | `/verify-email/{id}/{hash}` | Authenticated, signed link; throttled to 6 requests/minute; redirects after verification |
| `POST` | `/email/verification-notification` | Authenticated; throttled to 6 requests/minute; JSON status, or a dashboard redirect if already verified |
| `GET` | `/api/user` | Authenticated; returns the current user directly, without the CRUD response wrapper |

Registration limits names and email addresses to 255 characters and uses Laravel's default password rule with confirmation. Login rate limiting tracks failed attempts by normalized email and IP and blocks further attempts after five failures until the limiter expires.

Verification endpoints exist, but `User` does not implement `MustVerifyEmail`, and the API routes do not apply the custom `verified` middleware. Email verification is therefore not required for API access, and registration does not automatically send a verification email. The custom middleware would return `409` for an unverified user implementing that contract. The already-verified resend path redirects to `/dashboard`, which this backend does not serve.

## API reference

All paths below are relative to the backend. Send JSON request bodies with `Content-Type: application/json` and request JSON responses with `Accept: application/json`.

### Response format

Project, user, and worker reads use this envelope; creation of a project or user returns the same structure with `201`:

```json
{
  "success": true,
  "data": {}
}
```

Lists put an array in `data`. Project and user list queries sort newest first and paginate at 15 records; `?page=2` selects another page, but responses expose only the page's items, with no pagination totals or links. Worker lists are unpaginated.

Project/user updates return `200` with `{"success":true}`. Worker assignment returns `201` with `{"success":true}`. Deletes return `204` with no body. Clients should also handle `401` for unauthenticated API requests, `403` for denied access, `404` for missing resources, `419` for failed session/CSRF checks, and Laravel's `422` validation response containing `message` and `errors`.

Errors do not consistently use a `success` field. For example, a missing project on the show endpoint explicitly returns `{"success":false,"message":"Project not found"}`. Some missing-project update/assignment requests return `403` during Form Request authorization before reaching the controller's not-found handling.

### Projects

| Method | Path | Permission |
| --- | --- | --- |
| `GET` | `/api/projects` | Authenticated; results scoped as described above |
| `POST` | `/api/projects` | Manager |
| `GET` | `/api/projects/{project}` | Manager or assigned user |
| `PUT/PATCH` | `/api/projects/{project}` | Manager or assigned project lead |
| `DELETE` | `/api/projects/{project}` | Manager or assigned project lead |

Example creation payload:

```json
{
  "name": "Website redesign",
  "client_name": "Example Client",
  "budget": 15000000,
  "deadline": "2026-12-31 17:00:00",
  "status": "planning"
}
```

| Field | Create | Update |
| --- | --- | --- |
| `name` | Required string | Optional string |
| `client_name` | Required string | Optional string |
| `budget` | Required integer | Optional integer |
| `deadline` | Required date | Optional date |
| `status` | Optional: `planning`, `implementing`, or `finished`; defaults to `planning` | Optional; same allowed values |

Updates are partial for both PUT and PATCH. The API sets no minimum budget and does not require a future deadline. Dates are cast to datetimes, budgets to integers. There is no separate client entity or automatic assignment of the project creator.

### Users

All user management endpoints require a manager:

| Method | Path | Action |
| --- | --- | --- |
| `GET` | `/api/users` | List users |
| `POST` | `/api/users` | Create user |
| `GET` | `/api/users/{user}` | Read user |
| `PUT/PATCH` | `/api/users/{user}` | Partially update user |
| `DELETE` | `/api/users/{user}` | Delete user and cascade their project memberships |

Example creation payload:

```json
{
  "name": "Alex User",
  "role": "project_lead",
  "email": "alex@example.com",
  "password": "replace-with-a-strong-password"
}
```

| Field | Create | Update |
| --- | --- | --- |
| `name` | Required string | Optional string |
| `role` | Optional, nullable; `manager`, `project_lead`, `frontend`, `backend`, or `ui_ux` | Optional, nullable; same allowed values |
| `email` | Required valid, unique email | Optional valid, unique email |
| `password` | Required string, minimum 8 characters | Optional string, minimum 8 characters |

The update email rule does not exclude the current user, so resubmitting an unchanged email fails uniqueness validation. Omit it when changing other fields. Omit the password to preserve it; an explicitly empty password fails API validation. Passwords are hashed by the model and hidden from responses, along with remember tokens.

### Project workers

| Method | Path | Permission and behavior |
| --- | --- | --- |
| `GET` | `/api/projects/{project}/workers` | Manager or assigned user; returns users with membership data under `pivot` |
| `POST` | `/api/projects/{project}/workers` | Manager or assigned project lead; attaches a user or updates their existing membership |
| `DELETE` | `/api/projects/{project}/workers/{worker}` | Manager or assigned project lead; detaches the user without deleting the account |

Example assignment payload:

```json
{
  "user_id": 1,
  "jobdesk": "Coordinate delivery and review work",
  "is_project_lead": true
}
```

`user_id` must be an existing user's integer ID. The project ID comes from the route and must exist; clients do not need to send `project_id`. `jobdesk` is an optional nullable string, and `is_project_lead` is an optional boolean defaulting to `false`.

POST uses `syncWithoutDetaching`, so it preserves other workers and updates an existing membership instead of creating a duplicate. Omitted `jobdesk` and `is_project_lead` values are saved as `null` and `false`, including when updating an existing assignment. Include both fields when preserving their previous values. `{worker}` is the user ID, not the pivot row ID; detaching a nonexistent membership still succeeds with `204`.

## Data model

| Table | Stored data and relationships |
| --- | --- |
| `users` | ID, name, nullable role, unique email, nullable email verification timestamp, password, remember token, creation/update timestamps |
| `projects` | ID, name, client name, integer budget, status defaulting to `planning`, deadline timestamp, creation/update timestamps |
| `project_user` | ID, project/user foreign keys, lead flag defaulting to false, nullable job description, creation/update timestamps; unique project/user pair |
| `password_reset_tokens` | Email-keyed password reset tokens and creation time |
| `sessions` | Database-backed session payloads and activity metadata |
| `cache`, `cache_locks` | Database cache and lock storage |
| `jobs`, `job_batches`, `failed_jobs` | Database queue infrastructure |
| `personal_access_tokens` | Sanctum token storage migration; no token issuance workflow is implemented |

`Project::workers()` and `User::projects()` form a many-to-many relationship through `project_user` and expose `jobdesk` and `is_project_lead` on the pivot. Deleting a project or user cascades its membership rows. Neither model uses soft deletes, so application deletes are permanent.

Membership migrations include timestamps, but the relationships do not call `withTimestamps()`, so the current attach/sync operations do not automatically maintain them. The standalone `ProjectUser` model is not used by the assignment service and does not override its inferred table name to `project_user`; membership operations use the relationship instead.

## Code structure

| Location | Responsibility |
| --- | --- |
| `app/Http/Controllers` | Project, user, and worker JSON endpoints; controllers call services and authorize operations |
| `app/Http/Controllers/Auth` | Registration, login/logout, password reset, and verification responses |
| `app/Http/Requests` | API validation and request authorization; login validation and rate limiting |
| `app/Http/Middleware` | Custom JSON-oriented email verification middleware |
| `app/Services` | Project/user persistence, project listing scope, and worker attach/detach operations |
| `app/Models` | Eloquent attributes, casts, relationships, and role helpers |
| `app/Policies` | Project and user authorization rules |
| `app/Filament/Resources` | Project/user pages, form schemas, detail schemas, tables, and workers relation manager |
| `app/Filament/Widgets` | Five dashboard statistics, chart, and table widgets |
| `app/Providers` | Forced HTTPS URL generation, password-reset URL customization, and Filament panel registration |
| `bootstrap/app.php` | Route registration, health route, stateful API middleware, `verified` alias, and JSON exception rendering for API paths |
| `routes/api.php` | Authenticated API resource routes |
| `routes/auth.php`, `routes/web.php` | Session authentication routes and root version response |
| `routes/console.php` | Default `inspire` command; no application schedules are defined |
| `config` | Database, auth/session, CORS, Sanctum, mail, cache/queue, filesystem, logging, and service settings |
| `database/migrations` | Application and Laravel infrastructure tables |
| `database/factories`, `database/seeders` | Test/development data; project/user factories, an empty assignment factory, and a single-user seeder |
| `resources/views` | Placeholder directory; no custom frontend pages |
| `tests/Feature`, `tests/Unit` | Pest tests |

The API returns Eloquent JSON through controllers rather than API Resource classes and has no versioned route prefix. Filament resources use Eloquent directly rather than the API services.

## Tests and maintenance

Feature tests use `RefreshDatabase`, an in-memory SQLite database, array-backed sessions/cache/mail, and synchronous queues as configured in [phpunit.xml](phpunit.xml) and [tests/Pest.php](tests/Pest.php). Existing tests cover project/user CRUD, nullable user roles, worker assignment/removal, manager/lead/team policies, registration, authentication, password reset, and signed email verification. Some example test files only check the root route; there are no dedicated Filament interaction tests.

Run the complete suite:

```bash
php artisan test --compact
```

Run a focused file directly, including when vendor executables lack executable permission:

```bash
php vendor/bin/pest --compact tests/Feature/AuthorizationTest.php
```

`composer run test` clears cached configuration before invoking Artisan's test command. Do not append `--no-interaction` to `php artisan test`; this command forwards it to the test runner, which does not support that option.

Useful maintenance commands:

```bash
# Inspect routes and development processes.
php artisan route:list --no-interaction
php artisan dev:list --no-interaction

# Apply migrations or clear generated framework caches.
php artisan migrate --no-interaction
php artisan optimize:clear --no-interaction

# Republish Filament assets if needed.
php artisan filament:assets --no-interaction

# Process queued jobs when using a queue connection.
php artisan queue:work --no-interaction

# Format changed PHP files.
php vendor/bin/pint --dirty --format agent
```

The default log mailer writes notifications to application logs, normally `storage/logs/laravel.log`. Database sessions and cache require migrations before authentication works.

## Current limitations

These are existing implementation details to account for when integrating or deploying:

- Production panel access is incomplete: `User` does not implement Filament's `FilamentUser` contract or `canAccessPanel()`. Filament denies panel access outside the `local` environment for this model.
- The API scopes project lists to assignments, while the admin project list and all dashboard widgets query all projects. There is no custom panel access rule restricting login to managers in local environments.
- Dashboard labels do not apply active/upcoming filters or track collected income. Their exact calculations are documented above.
- Verification is optional in practice. Frontend redirect configuration is incomplete, and the already-verified notification redirect targets a backend path that does not exist.
- HTTPS URL generation is unconditional, including local development.
- API and admin validation differ: the admin status field is free text and role fields use suggestions rather than the API's allowed-value rules. API budgets have no nonnegative constraint, and unchanged emails fail user-update uniqueness validation.
- There is no API endpoint for issuing tokens, managing roles separately, editing memberships with PATCH, uploading files, or managing separate task/checklist records. Membership details are updated through the worker POST endpoint.
- No billing, payment collection, automatic deadline reminders, or application-specific scheduled jobs are implemented. Optional storage and external-service configuration entries do not imply corresponding product features.
- `composer run setup` references a missing JavaScript manifest. Use the manual PHP/Filament setup until a frontend build is added.

## License

`composer.json` declares the project license as MIT. This repository currently has no standalone license file.
