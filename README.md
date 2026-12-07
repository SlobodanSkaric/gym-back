# ForgeGym

Laravel **monolith** for gym management: members, coaches, and administrators.

UI is Blade + Tailwind CSS. Auth is session-based (multi-guard). Database is **PostgreSQL**.

## Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 9 |
| UI | Blade + Tailwind CSS + Vite |
| Auth | Session guards (`web`, `coach`, `admin`) |
| DB | PostgreSQL |

## Features

- Public landing page
- Login / register (member or coach)
- Role-aware dashboard
- Members, coaches, admins, training programs
- Membership payment that activates member status

## Setup

```bash
composer install --ignore-platform-reqs   # if PHP > 8.3
cp .env.example .env
php artisan key:generate
```

Configure PostgreSQL in `.env` (`DB_CONNECTION=pgsql`, host, port, database, user, password), then:

```bash
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@forge.gym` | `password` |
| Coach | `coach@forge.gym` | `password` |
| Member | `user@forge.gym` | `password` |

Member starts inactive — after login use **Membership** to activate the account.

## Dev assets

```bash
npm run dev
```

## Notes

- Historical table names are kept (`admistrator`, `coach`, `payment`).
- The app runs via `routes/web.php` (Blade monolith, no API client).
