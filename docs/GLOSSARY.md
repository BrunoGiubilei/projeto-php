# Glossary

Terms used across the StayFlow project and where they live.

## Tooling and workflow

| Term | Meaning | Where |
|---|---|---|
| CI (Continuous Integration) | Automated checks that run on every push / pull request | — |
| GitHub Actions | GitHub's CI service | `.github/workflows/ci.yml` |
| Workflow | The YAML file describing what CI runs | `.github/workflows/ci.yml` |
| Job | One block of a workflow (here: `backend`, `frontend`) | `.github/workflows/ci.yml` |
| Step | A single command inside a job | `.github/workflows/ci.yml` |
| Runner | The throwaway GitHub machine that executes a job (`ubuntu-latest`) | — |
| Composer | PHP dependency manager | `backend/composer.json` |
| npm | JavaScript dependency manager | `frontend/package.json` |
| Pint | PHP code formatter (like Prettier) | default config |
| PHPStan + Larastan | Static analysis for PHP: finds type errors without running the code | `backend/phpstan.neon` |
| PHPUnit | PHP test framework | `backend/tests/` |

## Backend (Laravel)

| Term | Meaning | Where |
|---|---|---|
| Sanctum | Laravel package for token-based API authentication | `backend/config/sanctum.php` |
| Policy | Authorization rule answering "who can do what" | `backend/app/Policies/` |
| FormRequest | Class that validates input before the controller runs | `backend/app/Http/Requests/` |
| Resource | Transforms a model into the JSON returned by the API | `backend/app/Http/Resources/` |
| Migration | Versioned schema change for the database | `backend/database/migrations/` |
| Seeder | Class that fills the database with sample data | `backend/database/seeders/` |
| Factory | Generates fake model data (used by seeders and tests) | `backend/database/factories/` |
| Enum | Type with a fixed set of values (`UserRole::Admin`) | `backend/app/Enums/` |
| Action | A small class that performs one use case (`SaveBooking`) | `backend/app/Actions/` |
| HasManyThrough | Indirect Eloquent relation (User → Unit through Property) | `backend/app/Models/User.php` |
| Scoped binding | Guarantees the child in the URL belongs to the parent (else 404) | `backend/routes/api.php` |
| N+1 | One extra query per list item; fixed with eager loading (`with`) | — |
| EXPLAIN | MySQL command that shows how a query will run | — |

## Frontend (Angular)

| Term | Meaning | Where |
|---|---|---|
| Angular Material (M3) | Component library built on Material Design 3 | `frontend/src/styles.scss` |
| Transloco | Angular i18n library (runtime language switching) | `frontend/public/i18n/*.json` |
| Interceptor | Function that intercepts HTTP requests (injects the token, language) | `frontend/src/app/core/auth-interceptor.ts` |
| Guard | Protects routes (redirects to login when unauthenticated) | `frontend/src/app/core/auth-guard.ts` |
| Service | Injectable class holding shared state or API calls (`@Service()`) | `frontend/src/app/core/` |
| Signal | Angular reactive state primitive | `frontend/src/app/**` |
| Standalone component | Component without an NgModule | every component |
| Control flow | Built-in template syntax `@if`, `@for`, `@empty` | templates |
| Design token | Theme variable (`--app-primary`, `--mat-sys-*`) | `frontend/src/styles.scss` |
| Drawer / Dialog / Modal | Side panel / overlay window | invoices page / dialogs |
| Bearer token | `Authorization: Bearer <token>` header | interceptor |
| Accept-Language | Header carrying the preferred language | interceptor + `SetLocale` middleware |

## Infrastructure

| Term | Meaning | Where |
|---|---|---|
| Docker volume | Persistent storage that survives container restarts | `docker-compose.yml` (`db_data`) |
| Healthcheck | Periodic container health probe | `docker-compose.yml` |
| Container | One isolated running process group (app, web, db) | `docker-compose.yml` |
| Bind mount | Host folder mapped into the container (live code reload) | `docker-compose.yml` |
