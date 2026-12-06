# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Governance: Taskino Is the System of Record

Web UI: <http://localhost:8081>. The MCP server is registered in `.mcp.json`, and every tool
defaults to the project `SentrySMP`. Tool reference:
`~/Projects/external/taskino/mcp/docs/agent-guide.md`.

- **Preflight first,** before any work that creates, changes, or completes something in this
  repo: make a real `list_tasks` call and check that it returns. Seeing the tools listed doesn't
  prove they work. Answering questions or reading code needs no check.
- **If the call fails:** say that Taskino is unreachable, then **stop**. No fallback task file, no
  TODO list, and no carrying on with the plan to file tasks later. **Never start, restart, or
  rebuild Taskino or the local `node` MCP build.** They belong to the owner (Taskino runs as the
  systemd user service `taskino`, or `PORT=8081 NODE_ENV=production mise exec node@22 -- node server/dist/server.js`
  in `~/Projects/external/taskino`). Only the owner can override this, explicitly, and only for
  that conversation.
- **Work from tasks, not from prompts.** When the owner asks for work in a prompt, find the
  matching Taskino task or create one first, then work from it. Put scope, progress and results
  in the task, not only in the chat. Skip this only when the owner explicitly says to work
  without a task.
- **Code modification guard:** change code only when a Taskino task exists in `SentrySMP`
  and the change fits its scope. No task: propose one instead of changing code. Authorized but
  not filed: create the task first.
- Before starting, check whether the task is already partly or fully built. If it's done, say so
  and stop. If it's partial, build only what's missing. Set the task `in_progress` when you
  start, and log progress with `add_note`.
- **Finishing:** there is no test suite, so verify with `php -l` on changed PHP files,
  `php artisan route:list` when routes changed, and `php artisan migrate --pretend` for new
  migrations. Deployment (`dotnet cake build-ftp-laravel.cake` from `build/`) is the owner's
  step. Then add a note saying what changed and how it was verified, and set the task to
  `verification`. **Never set `done` (or `isDone`) without the user's explicit confirmation.**
- **Channels are not interchangeable:**
  - The **Developer Journal** is lasting engineering context. Write it once the work is verified.
  - `add_note` is progress on one task.
  - **Documents** (HTML) are long-form docs and plans.
- **Identity:** you write as the agent account `claude`. Its key reaches the MCP server
  through `TASKINO_API_KEY` in the gitignored `.claude/settings.local.json`. If your notes show
  **Guest**, the key isn't loaded, so tell the owner. Never copy the key into a tracked file.
- Never link a task to a version unless the owner names one.
- **Roadmap:** what's next lives in Taskino. Read the open tasks in `SentrySMP`, and don't
  keep a roadmap in this file.

## Project Overview

SentrySMP is a Minecraft SMP shopping website built with Laravel 12. It allows players to purchase in-game items (keys, ranks, bundles, gems, battle passes, vouchers) and handles delivery via a game server HTTP API. An Admin panel is embedded in the same Laravel app. A separate ASP.NET microservice (`SentrySMP.Images`) handles image storage and serving.

## Commands

```bash
# Install PHP dependencies
composer install

# Copy and configure environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Start dev server
php artisan serve

# Run the Images microservice (from repo root)
dotnet run --project SentrySMP.Images
```

## Architecture

### Repository Structure

| Path | Type | Role |
|---|---|---|
| `./` (repo root) | Laravel 12 App | Main shop + Admin panel + REST API |
| `SentrySMP.Images/` | ASP.NET Web API | Standalone microservice for image storage and serving |

### Laravel App Layout (repo root)

```
app/
  Http/Controllers/
    Admin/          # Admin panel controllers (CRUD for all product types)
    Api/            # REST API controllers (commands, status)
    Shop/           # Shop-facing controllers
    HomeController  # Public pages
    PageController  # Static content pages
    PaymentController
    ShopController
  Models/           # Eloquent models for all entities
  Services/
    CommandQueueService
    PayPalService
    StripeService
    VoucherService
database/migrations/  # All schema migrations
resources/views/
  admin/            # Admin panel Blade templates
  layouts/
  pages/            # Static/info pages
  shop/             # Shop Blade templates
routes/
  web.php           # Web routes (shop + admin)
  api.php           # API routes (game server callbacks)
```

### Key Design Decisions

**Single Laravel app for shop + admin.** The admin panel lives under an `/admin` route prefix with its own controllers in `app/Http/Controllers/Admin/`. No separate process.

**Command delivery** to the Minecraft game server uses an HTTP API via `CommandQueueService`. Commands are queued in the `command_queue` table and delivered asynchronously.

**Payment processing** via PayPal (`PayPalService`) and Stripe (`StripeService`). Webhooks are handled in `PaymentController`.

**Vouchers** are managed through `VoucherService` and tracked in `vouchers` + `voucher_usages` tables.

**Images** are served by the separate `SentrySMP.Images` ASP.NET microservice. Configure its base URL in `.env` as `IMAGES_BASE_URL`.

### Data Layer

- Database: MySQL
- Migrations live in `sentrysmp-laravel/database/migrations/`
- Run migrations: `php artisan migrate`

### Configuration

Copy `sentrysmp-laravel/.env.example` to `sentrysmp-laravel/.env` and fill in real values. Key variables:

- `DB_*` — MySQL connection
- `APP_KEY` — Laravel app key (generate with `php artisan key:generate`)
- `PAYPAL_*` — PayPal credentials
- `STRIPE_*` — Stripe credentials
- `IMAGES_BASE_URL` — Base URL for the Images microservice
- `GAME_SERVER_URL` + `GAME_SERVER_API_KEY` — Game server delivery API

### Adding a New Shop Product Type

1. Create a migration in `database/migrations/`
2. Add an Eloquent model in `app/Models/`
3. Add an Admin controller in `app/Http/Controllers/Admin/`
4. Add a Shop controller in `app/Http/Controllers/Shop/` if needed
5. Add routes in `routes/web.php`
6. Add Blade views in `resources/views/admin/` and `resources/views/shop/`

### Images Microservice

The `SentrySMP.Images` ASP.NET project is still used for image storage. Deploy it separately via the Cake script:

```bash
# From build/ directory
dotnet cake build-ftp-images.cake
```
