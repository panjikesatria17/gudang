# Queue & Worker setup

Recommended production setup:

- Use Redis as queue driver (fast and reliable).
- Install Laravel Horizon for monitoring: `composer require laravel/horizon` and configure per docs.
- For simple setups use Supervisor config in `deploy/supervisor/laravel-worker.conf`.

Environment:

- Set `QUEUE_CONNECTION=redis` in `.env` and configure `REDIS_HOST`.

Supervisor example is provided in `deploy/supervisor/laravel-worker.conf`.

Horizon example is in `deploy/horizon/horizon.conf`.

For local development you can use `php artisan queue:work --queue=default` or run `npm run dev` which includes a queue:listen in the dev script.
