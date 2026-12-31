# GVP Laravel Template

A Laravel React starter template for new applications created with `laravel new --using`.

Requires PHP 8.4+ and Node.js 22.12+.

## Usage

```bash
laravel new my-app --using=gvp/gvp-laravel-template
```

The template includes Laravel's React starter kit with two-factor authentication and passkeys, Larastan, Pest with browser testing, Laravel Boost, the Laravel AI SDK, Laravel MCP, Laravel Converse, S3 filesystem support, Spatie Permission, and Spatie Login Link.

After installation, the database is migrated and seeded with:

- `admin@test.com` with password `test1234` and the `Admin` role.
- `user@test.com` with password `test1234` and no role.

In local environments, the login page displays shortcuts for both seeded users.

The Laravel installer handles frontend dependencies and assets. Use `--npm` to install and build them, or `--no-node` to skip them. After selecting a different database, run `php artisan db:seed --class=UserSeeder` to seed its local users.

## Frontend tooling

[Vite+](https://viteplus.dev) builds, lints, and formats the frontend. Its settings are in `vite.config.ts`.

```bash
npm run check
npm run check:fix
```

## Passkeys

Passkeys only work when `APP_URL` matches the address in your browser, including the port. For example, set `APP_URL=http://localhost:8000` when you use `php artisan serve`.

New users must verify their email address before they can open the dashboard. To turn this off, remove `MustVerifyEmail` from the `User` model.

## AI agents

The template includes an `Assistant` agent in `app/Ai/Agents`, registered as a chat bot in `routes/bot.php`. Add an AI provider key such as `OPENAI_API_KEY` to `.env`, then talk to it in the terminal:

```bash
php artisan converse:chat assistant
```

To answer on Slack, Telegram, GitHub, or Microsoft Teams, add the connection in `routes/bot.php` and run `php artisan converse:setup slack`. Chat platforms need a public URL and a running queue worker.

A web chat is included but disabled, so new apps do not expose its page or endpoints. To enable it, set `CONVERSE_WEB_CHAT_ENABLED=true` in `.env`, run a queue worker, and open `/chat`. Verified users can then chat with the assistant, and each reply calls your AI provider. To build your own interface, replace `resources/js/pages/chat.tsx` or use the `useChat` hook from `@laravel/converse-react`.

Agent evals live in `tests/Evals`. They call a real model, so normal test runs skip them. Run them with `./vendor/bin/pest --evals`.

## Testing

```bash
npm ci
npm run build
npx playwright install chromium
composer run ci:check
```

Tests use an in-memory SQLite database. AI tests use fake responses, and S3 tests do not contact AWS.
