# StayFlow

StayFlow is a **study project**: a fictional short-term rental PMS (Property
Management System) built to practice a LAMP + Angular stack end to end. It is
not a real product, it has no real customer data, and every name in the seeded
database is randomly generated.

## Stack

| Layer | Technology |
|---|---|
| Runtime | PHP 8.6 + Apache + MySQL 8.4 (Docker) |
| Backend | Laravel 13 API with Sanctum token auth |
| Frontend | Angular 22 + Angular Material (M3) |
| i18n | Transloco (English, Portuguese, Spanish) |
| Quality | PHPUnit, PHPStan + Larastan (level 7), Pint |
| CI | GitHub Actions |

## Features

- Token authentication (register / login / logout / me)
- Role-based access control: `admin`, `operator`, `viewer`
- Properties and units management
- Guests directory
- Bookings with availability check and **no double-booking**
  (database transaction + row lock on the unit)
- Invoices generated automatically when a booking is confirmed, partial
  payments, and invoice voiding
- Mock guest messaging (per booking)
- Financial report and dashboard
- Multi-language UI (EN / PT / ES)

## Project structure

```
projeto-php/
├── backend/          # Laravel API
├── frontend/         # Angular app
├── docker/php/       # PHP 8.6 + Apache Dockerfile
├── docs/             # PLAN.md, GLOSSARY.md
├── docker-compose.yml
└── stayflow.sh       # dev stack helper (start / stop / status / logs)
```

## Running locally

Requirements: Docker and Docker Compose.

```bash
./stayflow.sh start
```

| Service | URL |
|---|---|
| Frontend | http://localhost:4200 |
| API | http://localhost:8080 |
| MySQL | localhost:3307 |

Seeded logins (study credentials):

| Role | User | Password |
|---|---|---|
| admin | `admin` | `admin` |
| operator | `operator` | `operator` |
| viewer | `viewer` | `viewer` |

Other commands:

```bash
./stayflow.sh status   # containers and URLs
./stayflow.sh logs     # follow the logs
./stayflow.sh stop     # stop everything (the database volume is kept)
```

To reset the database with fresh sample data:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

## Tests and quality checks

```bash
docker compose exec app php artisan test
docker compose exec app vendor/bin/phpstan analyse
docker compose exec app vendor/bin/pint --test
```

The same checks run in CI (`.github/workflows/ci.yml`) on every push and pull
request, together with the Angular production build.

## Documentation

- `docs/PLAN.md` - study plan and roadmap
- `docs/GLOSSARY.md` - terms used in the project and where they live
