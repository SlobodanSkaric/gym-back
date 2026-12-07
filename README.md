# ForgeGym

Laravel **monolit** za upravljanje teretanom: članovi, treneri i administratori.

UI je Blade + Tailwind CSS. Autentifikacija je session-based (multi-guard). Baza je **PostgreSQL**.

## Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 9 |
| UI | Blade + Tailwind CSS + Vite |
| Auth | Session guards (`web`, `coach`, `admin`) |
| DB | PostgreSQL |

## Features

- Javna landing stranica
- Login / registracija (član ili trener)
- Dashboard po ulozi
- Članovi, treneri, administratori, trenažni programi
- Plaćanje članarine koje aktivira status člana

## Setup

```bash
composer install --ignore-platform-reqs   # ako je PHP > 8.3
cp .env.example .env
php artisan key:generate
```

Podesi PostgreSQL u `.env` (`DB_CONNECTION=pgsql`, host, port, baza, user, password), zatim:

```bash
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

Otvori `http://127.0.0.1:8000`.

## Demo nalozi

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@forge.gym` | `password` |
| Coach | `coach@forge.gym` | `password` |
| Member | `user@forge.gym` | `password` |

Član počinje kao neaktivan — posle logina koristi **Članarina** da aktivira nalog.

## Dev assets

```bash
npm run dev
```

## Notes

- Istorijska imena tabela su zadržana (`admistrator`, `coach`, `payment`).
- Aplikacija radi preko `routes/web.php` (Blade monolit, bez API klijenta).
