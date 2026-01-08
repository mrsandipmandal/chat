# BeyondCode WebSockets Setup (local & production)

Follow these steps to install & run the WebSocket server (Pusher-compatible) using BeyondCode's `laravel-websockets` package.

## Install (already present in composer.json)

1. Ensure package is installed:

   composer require beyondcode/laravel-websockets

2. Publish vendor config and assets:

   php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag=config
   php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag=migrations

3. (Optional) Publish broadcast routes: (if not already done)

   php artisan vendor:publish --provider="Illuminate\Broadcasting\BroadcastServiceProvider"

4. Run migrations (created chat tables & websockets migrations):

   php artisan migrate

## .env configuration

Set these values to use a local WebSocket server (Pusher-compatible)

    BROADCAST_DRIVER=pusher
    PUSHER_APP_ID=local-chat
    PUSHER_APP_KEY=localkey
    PUSHER_APP_SECRET=localsecret
    PUSHER_APP_CLUSTER=mt1

    # connect to local websocket server
    PUSHER_HOST=127.0.0.1
    PUSHER_PORT=6001
    PUSHER_SCHEME=http

    # for Vite / client config
    VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
    VITE_PUSHER_HOST="${PUSHER_HOST}"
    VITE_PUSHER_PORT="${PUSHER_PORT}"
    VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
    VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"

## Key configuration points (done in this project)

- `config/broadcasting.php` is configured to point `pusher` driver at `127.0.0.1:6001` (non-TLS) for local development.
- `config/websockets.php` was published and contains apps config that uses your `PUSHER_APP_*` variables.
- `App\Providers\BroadcastServiceProvider` is enabled and uses a session-based auth middleware `session.auth` to allow broadcasting auth using the project's session-based login.
- `routes/channels.php` contains authorization callbacks for `private-chat.{roomId}` and `presence-chat.{roomId}`.

## Running the server (development)

1. Start the websocket server in a terminal (local development):

   php artisan websockets:serve

2. Visit `/laravel-websockets` to view the dashboard (default path from config).

3. Make sure your front-end uses `pusher-js` and is configured to connect to your host/port (the repository has `public/chat/js/chat.js` wired up for this.)

## Running in Production

- Run the websocket server as a supervised daemon (Supervisor or systemd) using `php artisan websockets:serve`.
- Use SSL (set `scheme` to `https`, configure `ssl.local_cert` and `ssl.local_pk` in `config/websockets.php` or use a reverse proxy with TLS termination).
- Optionally set replication mode to `redis` for multi-instance setups using `WEBSOCKETS_REPLICATION_MODE=redis` and configure Redis connection.

## Testing

- Open two browsers (different users) and login; go to chat page and open same room — presence and message passing should work.
- Use the WebSocket dashboard to watch channels and connections.

## Notes

- We added a `session.auth` middleware that maps `session('usersl')` to `Auth::loginUsingId()` so channel authorization works with your existing login system.
- Ensure `php artisan storage:link` is run to serve uploaded files (if using `public` disk for chat attachments).

If you want, I can now add the UI markup and final UI improvements (file upload UI, message bubble timestamps, seen indicators, tests) and wire up unit/integration tests and supervisor example configs.
