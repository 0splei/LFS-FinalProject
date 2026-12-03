# Idea

A personal idea tracker built with Laravel. Capture an idea, describe it in Markdown, attach reference links and an image, break it into steps, and move it through a simple lifecycle from **Pending** to **In Progress** to **Completed**.

Each user only sees and manages their own ideas.

## Features

- **Accounts** — register, log in, log out, and edit your name, email, or password from the profile page. Changing your email sends a notification to the previous address.
- **Ideas** — create, view, edit, and delete ideas. Descriptions are written in Markdown and rendered on the idea page.
- **Status tracking** — every idea is `Pending`, `In Progress`, or `Completed`. The index page filters by status and shows a count for each.
- **Steps** — add a checklist of steps to an idea and tick them off as you go.
- **Links** — attach any number of URLs to an idea.
- **Images** — upload a cover image (up to 5 MB) for an idea, and remove it again without deleting the idea.

## Tech stack

- [Laravel](https://laravel.com) 13 on PHP 8.3+ (CI runs on PHP 8.5)
- Blade templates with [Alpine.js](https://alpinejs.dev) for interactivity
- [Tailwind CSS](https://tailwindcss.com) 4, built with Vite
- SQLite by default, configurable to any database Laravel supports
- [Pest](https://pestphp.com) for tests, including browser tests via Playwright
- Pint, Rector, and Larastan for formatting and static analysis

## Requirements

- PHP 8.3 or newer with the usual Laravel extensions, including `pdo_sqlite` for the default setup
- Composer 2
- Node.js 22 and npm

If you use [Laravel Herd](https://herd.laravel.com), it provides all of this out of the box.

## Getting started

Clone the repository and run the setup script. It installs PHP and JavaScript dependencies, creates `.env` from `.env.example`, generates the application key, runs migrations, and builds the frontend assets.

```bash
git clone <repository-url> idea
cd idea
composer setup
```

Then start the development server, queue listener, log viewer, and Vite dev server together:

```bash
composer dev
```

Open the URL shown in the terminal (by default <http://localhost:8000>), register an account, and start adding ideas.

### Manual setup

If you prefer to run each step yourself:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

## Configuration

Settings live in `.env`. The defaults in `.env.example` are enough for local development:

| Variable | Default | Notes |
| --- | --- | --- |
| `APP_URL` | `http://localhost:8000` | Used when generating absolute URLs. |
| `DB_CONNECTION` | `sqlite` | Uses `database/database.sqlite`. Set to `mysql` or `pgsql` and fill in the `DB_*` variables to use another database. |
| `SESSION_DRIVER` | `database` | Sessions are stored in the database. |
| `QUEUE_CONNECTION` | `database` | `composer dev` starts a queue worker for this. |
| `CACHE_STORE` | `database` | |
| `MAIL_MAILER` | `log` | Emails, such as the email-changed notice, are written to the log. Configure a real mailer for production. |
| `FILESYSTEM_DISK` | `local` | Idea images are stored on the `public` disk. Run `php artisan storage:link` so they can be served. |

Run `php artisan storage:link` once after setup so uploaded idea images are reachable in the browser.

## Running tests

The full CI pipeline, which you can run locally, clears the config cache, checks formatting, runs static analysis, and runs the test suite:

```bash
composer test
```

Run only the test suite, or a subset of it:

```bash
php artisan test
php artisan test --filter=CreateIdeaTest
```

Browser tests in `tests/Browser` need Playwright. Install its browser once with:

```bash
npx playwright install chromium
```

## Code quality

```bash
composer lint        # format PHP with Pint
composer lint:check  # check formatting without changing files
composer types:check # run Larastan (PHPStan)
composer format      # run Rector, then Pint
composer ci:check    # frontend checks, type checks, and tests
```

Frontend checks run through Vite+ with `npm run check` (or `npm run check:fix` to apply fixes).

## Project structure

```
app/
  Actions/           CreateIdea and UpdateIdea, which save an idea with its steps and image
  Http/
    Controllers/     IdeaController, StepController, IdeaImageController, auth and profile controllers
    Requests/        Form validation, including IdeaRequest
  Models/            Idea, Step, User
  Policies/          IdeaPolicy, which ensures users only work with their own ideas
  IdeaStatus.php     Pending / InProgress / Completed enum
database/
  migrations/        ideas and steps tables, plus the default user tables
  factories/         Factories for ideas, steps, and users
resources/
  views/idea/        Index and detail pages
  views/components/  Reusable Blade components, including the idea modal and form fields
  views/auth/        Login and registration pages
  views/profile/     Profile settings page
  js/                Alpine.js and Axios bootstrap
routes/web.php       All application routes
tests/               Pest feature and browser tests
```

## Routes

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/` | Your ideas, optionally filtered by `?status=` |
| `POST` | `/ideas` | Create an idea |
| `GET` | `/ideas/{idea}` | View an idea |
| `PATCH` | `/ideas/{idea}` | Update an idea |
| `DELETE` | `/ideas/{idea}` | Delete an idea |
| `DELETE` | `/ideas/{idea}/image` | Remove an idea's image |
| `PATCH` | `/steps/{step}` | Mark a step complete or incomplete |
| `GET`, `POST` | `/register` | Sign up (guests only) |
| `GET`, `POST` | `/login` | Log in (guests only) |
| `DELETE` | `/logout` | Log out |
| `GET`, `PATCH` | `/profile` | View and update your profile |

Every idea route requires authentication, and access to an idea is checked by `IdeaPolicy`.

## Contributing

1. Create a branch from `main`.
2. Make your change and add or update tests for any behavior you change.
3. Run `composer test` and make sure it passes.
4. Open a pull request against `main`. CI runs the same checks on every push and pull request.

## This was the Final Project for the "Laravel from Scratch 2026 (https://laracasts.com/series/laravel-from-scratch-2026) Course
