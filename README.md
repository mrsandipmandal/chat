composer require beyondcode/laravel-websockets

php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider"
php artisan vendor:publish --provider="Illuminate\Broadcasting\BroadcastServiceProvider"

Configure .env file:
    BROADCAST_DRIVER=pusher
    QUEUE_CONNECTION=sync

    PUSHER_APP_ID=local-chat
    PUSHER_APP_KEY=localkey
    PUSHER_APP_SECRET=localsecret
    PUSHER_APP_CLUSTER=mt1

    WEBSOCKETS_PORT=6001

config/broadcasting.php :

    'pusher' => [
        'driver' => 'pusher',
        'key' => env('PUSHER_APP_KEY'),
        'secret' => env('PUSHER_APP_SECRET'),
        'app_id' => env('PUSHER_APP_ID'),
        'options' => [
            'cluster' => env('PUSHER_APP_CLUSTER'),
            'useTLS' => false,
            'host' => '127.0.0.1',
            'port' => 6001,
            'scheme' => 'http',
        ],
    ],

