# EXVIA

Landing page for Exvia (exhibition booth design & construction).

Front HTML lives in `resources/theme/` inside this Laravel app. Static assets are under `public/assets/`. Clean routes; home = `index-2.html`.

| URL | Page |
|-----|------|
| `/` | Home (`index-2`) |
| `/about-us` | About |
| `/contact-us` | Contact |
| `/services` | Services |
| `/*.html` | 301 → clean path |

## Docker (recommended)

```bash
cd exvia-app
docker compose up -d --build
```

Open: [http://localhost:8090](http://localhost:8090)

| Service | Access |
|---------|--------|
| App (Nginx + PHP 8.3) | `http://localhost:8090` |
| MySQL 8.4 | inside Docker as host `mysql` (DB `exvia` / user `exvia` / pass `exvia`) |
| Redis 7 | inside Docker as host `redis` |

On boot the app waits for MySQL, runs migrations, then starts PHP-FPM. Session/cache/queue use Redis.

Useful commands:

```bash
docker compose logs -f app
docker compose exec app php artisan migrate
docker compose exec app php artisan tinker
docker compose exec mysql mysql -uexvia -pexvia exvia
docker compose down          # stop
docker compose down -v       # stop + wipe MySQL/Redis volumes
```

To publish MySQL/Redis on the host, uncomment the `ports:` blocks in `docker-compose.yml`.

## Without Docker

```bash
composer install
cp .env.example .env
php artisan key:generate
# point DB_* / REDIS_* at your local services
php artisan migrate
php artisan serve --host=0.0.0.0 --port=8015
```
