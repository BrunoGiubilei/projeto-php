# Study plan: Senior Full Stack Engineer (LAMP / Angular)

Updated 11/12/2026. English interview on 15/12/2026.

## Goal

Prepare Bruno for the Senior Full Stack Engineer (LAMP / Angular) interview with
a realistic study project and review material, without using the company name.

## Study project: StayFlow

A fictional short-term rental PMS (Property Management System): properties,
units, bookings, guests, messages, payments and financial reports. The README
states clearly that it is a study project.

### Stack

- PHP 8.6 + Apache + MySQL 8.4 in Docker (LAMP)
- Laravel API
- Angular front end
- Git/GitHub with branches and pull requests
- PHPUnit + PHPStan + Pint in CI (GitHub Actions)

### Code scope

Authentication (Sanctum), properties/units, bookings (availability, no
double-booking), guests, invoices, financial report and the Angular UI.

### Documentation only (not coded)

Channel manager, MongoDB and AWS deploy.

## Documentation (English)

- `docs/HANDOFF.md`: situation, declared experience, pending items, plan,
  status log and next steps.
- `docs/interview-guide.md`: study material (PHP 8.x, Angular, MySQL/SQL/NoSQL,
  security/OWASP, LAMP/Linux, AWS, SonarCloud, STAR stories, English toolkit,
  questions to ask the interviewer).
- `docs/PLAN.md`: this plan.

## Docker infrastructure

```
projeto-php/
├── backend/          # Laravel API (mounted in the container)
├── frontend/         # Angular app
├── docker/php/Dockerfile
├── docker-compose.yml
└── docs/
```

- `docker/php/Dockerfile`: `php:8.6-apache`, `pdo_mysql`, `zip`, Composer,
  `mod_rewrite`, document root at `public/`.
- `docker-compose.yml`: `app` service (host 8080) and `db` (MySQL 8.4, host 3307),
  persistent volume and healthcheck.
- Always run `docker compose` from the project root, never from `docker/php`.

## Schedule (11–15/12/2026)

| Date | Focus |
|---|---|
| Fri 11/12 | Recreate docs · Docker + Laravel + Angular · ERD, migrations, seeders |
| Sat 12/12 | Auth + Properties/Units CRUD + tests · Angular login, interceptor, guard, list |
| Sun 13/12 | Bookings (availability, no double-booking) + invoice · Angular form + calendar |
| Mon 14/12 | Guests/mock messages · report + dashboard · indexes/EXPLAIN/N+1 · CI · mock interview in English |
| Tue 15/12 | Light review only |

## Working style

- Step by step: one small step at a time, with a checkpoint.
- The agent creates the files and runs the commands; the user follows each step.
- Conversation in Portuguese; project documents and code in English.

## Personal pending items (from the handoff)

- Check the Angular years discrepancy (said 4, dates give ~3).
- Confirm PHP/Apache/MySQL use throughout the Duzani period.
- Add English level to the resume.
- Confirm the questionnaire and resume were sent.

## Other front

FCamara technical interview (Java), deadline 29/12/2026. Study project:
https://github.com/BrunoGiubilei/webhooks
