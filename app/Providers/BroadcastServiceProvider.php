<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Register broadcast auth route using session-based middleware so Broadcast::routes
        // can authorize channels using the Signup model when the user is logged in via session
        Broadcast::routes(['middleware' => ['web', 'session.auth']]);

        require base_path('routes/channels.php');
    }
}
