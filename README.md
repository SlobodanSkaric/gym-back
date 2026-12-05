# gym-back

Laravel API for a small **gym membership** product: members (users), coaches, and administrators.

Pairs with the React client in [`gym-frontend`](https://github.com/SlobodanSkaric/gym-frontend).

## Project status

**Mid WIP / learning prototype** (last active ~Nov 2023 → Feb 2024). Not production-ready.

Roughly half of an MVP is sketched on the API; the admin/coach UIs and messaging are unfinished. Treat this as a portfolio snapshot of Laravel + Sanctum multi-role auth, not a finished product.

| Area | State |
| --- | --- |
| Domain models + migrations | Done (users, coaches, admins, training programs, payments, messages table) |
| Multi-guard login (user / coach / admin) | Done — Sanctum tokens with `role:*` abilities |
| Role middleware (`role:…`) | Done |
| User CRUD / register | Mostly done |
| Coach register + list/update | Partial |
| Admin CRUD | Partial |
| Membership payment → activate user status | Partial (`PUT /api/payment/user/{id}`) |
| Training programs | List only (`GET /api/trening_program`) |
| Messages | Migration/model only — **no API yet** |
| Tests | Default Laravel example tests only |
| Docs / polish | Typos and TODOs remain in controllers |

## Features (implemented)

- **Three actor types** with separate auth guards (`web` / `admin` / `coach`) and Sanctum personal access tokens
- **Registration**: `POST /api/user/reg`, `/api/coach/reg`, `/api/admin/reg`
- **Login**: `POST /api/login/{role}` where `role` ∈ `user|admin|coach`
- **Protected API** under `auth:sanctum` + custom `role` middleware
- **Membership status**: inactive users can record a payment and get `status = 1`; login can deactivate after payment expiry window
- **Form requests** for validation (register/login/update/payment)
- **API resources** for some user/coach/program responses

## Tech stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 9 |
| Auth | Laravel Sanctum (token abilities for roles) |
| PHP | ^8.0.2 |
| DB | MySQL/MariaDB (typical Laravel `.env`) |

## API map (current)

```text
POST   /api/user/reg
POST   /api/coach/reg
POST   /api/admin/reg
POST   /api/login/{role}          # user | admin | coach

# auth:sanctum + role middleware
apiResource  /api/admin           # role:admin
apiResource  /api/users           # role:user,admin,coach
GET/PUT      /api/coach…          # role-scoped
GET          /api/trening_program
PUT          /api/payment/user/{id}
```

## Setup

```bash
git clone https://github.com/SlobodanSkaric/gym-back.git
cd gym-back
composer install
cp .env.example .env   # if present; otherwise create .env from Laravel defaults
php artisan key:generate
# set DB_* in .env
php artisan migrate
php artisan serve
```

API base URL used by the frontend: `http://127.0.0.1:8000/api`.

## Related

Frontend: [SlobodanSkaric/gym-frontend](https://github.com/SlobodanSkaric/gym-frontend)

## Notes

- Some Form Request / DI wiring around login is unconventional; expect rough edges if you revive the project.
- Table/column names include historical typos (`admistrator`, `paymetn`, `trening_program` route spelling).
