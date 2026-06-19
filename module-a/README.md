# Geek Flea Market — REST API

REST API for a geek classifieds platform built with **Laravel 13** and **MariaDB**.

## Setup

### Requirements
- PHP 8.3+
- MariaDB / MySQL
- Composer

### Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Module-A
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and seed:
```bash
php artisan migrate:fresh --seed
```

Start the server:
```bash
php artisan serve
```

The API is available at `http://localhost:8000/api`.

## Default Accounts

| Name          | Email               | Phone              | Password    | Role      |
|---------------|---------------------|--------------------|-------------|-----------|
| Ethan Brooks  | ethan@ws-s17.kz     | +1 202 555 0143    | ethan_123   | user      |
| Olivia Carter | olivia@ws-s17.kz    | +44 7700 900321    | olivia_123  | moderator |

## Authentication

All protected endpoints require a Bearer token in the `Authorization` header:

```
Authorization: Bearer <token>
```

Tokens are 64-character hex strings generated on login.

---

## API Endpoints

### Auth

| Method | Path              | Auth | Description                        |
|--------|-------------------|------|------------------------------------|
| POST   | /auth/register    | —    | Register (phone + email required)  |
| POST   | /auth/login       | —    | Login with phone or email          |
| POST   | /auth/logout      | yes  | Revoke token                       |
| GET    | /profile          | yes  | Get own profile                    |
| PUT    | /profile          | yes  | Update own profile                 |
| GET    | /profile/adverts  | yes  | List own adverts (filter by ?status=) |

### Categories

| Method | Path         | Auth | Description          |
|--------|--------------|------|----------------------|
| GET    | /categories  | —    | List all categories  |

### Adverts

| Method | Path                   | Auth | Description                        |
|--------|------------------------|------|------------------------------------|
| GET    | /adverts               | —    | List published adverts (with VIP/TOP) |
| POST   | /adverts               | yes  | Create advert (draft)              |
| GET    | /adverts/{id}          | —    | Get advert details                 |
| PUT    | /adverts/{id}          | yes  | Edit advert                        |
| DELETE | /adverts/{id}          | yes  | Delete advert (draft/archived only)|
| PATCH  | /adverts/{id}/status   | yes  | Change status                      |

#### GET /adverts — Query Parameters

| Parameter   | Type    | Description                                   |
|-------------|---------|-----------------------------------------------|
| category_id | integer | Filter by category                            |
| price_min   | number  | Minimum price                                 |
| price_max   | number  | Maximum price                                 |
| search      | string  | Search in title, text, category name, username |
| sort_by     | string  | `date` (default) or `price`                   |
| sort_order  | string  | `asc` or `desc` (default: `desc`)             |

#### Status Transitions

**User (own adverts only):**
- `draft` → `moderation`, `archived`
- `published` → `draft`, `archived`
- `declined` → `draft`, `archived`

**Moderator (any advert):**
- `moderation` → `published`, `declined`
- `published` → `declined`

### Advantage Services

| Method | Path                     | Auth | Description                           |
|--------|--------------------------|------|---------------------------------------|
| GET    | /adverts/{id}/services   | yes  | List all services for an advert       |
| POST   | /adverts/{id}/services   | yes  | Attach or extend a VIP/TOP service    |

#### POST /adverts/{id}/services — Request Body

```json
{ "type": "vip" }
```

| Type | Duration | Behaviour                                                                                           |
|------|----------|-----------------------------------------------------------------------------------------------------|
| vip  | 7 days   | First 3 positions in listings (random), bypasses text filter, bypasses price filter within ±100    |
| top  | 3 days   | First position(s) before VIP block, respects all filters, sorted by activation time (newest first) |

If an active service of the same type already exists, its expiry is **extended** by the service duration (response HTTP 200).
If no active service exists, a new one is **created** (response HTTP 201).

---

## Project Structure

```
database/
  migrations/     — Database migrations
  seeders/        — DatabaseSeeder with test data
  DB_DUMP.sql     — SQL dump with all tables and test data

swagger/
  openapi.yaml    — Full OpenAPI 3.0 specification

app/
  Http/
    Controllers/  — AuthController, CategoryController, AdvertController, ServiceController
    Middleware/   — TokenAuthenticate (Bearer token auth)
  Models/         — User, Category, Advert, View, Service
```
