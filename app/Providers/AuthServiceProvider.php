<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Boot the authentication services for the application.
     *
     * @return void
     */
    public function boot()
    {
        /**
         * Register policy
         */

        // Register Product policy
Gate::define('read-product', function ($user) {
    return $user->role == 'editor' || $user->role == 'admin';
});

Gate::define('create-product', function ($user) {
    return $user->role == 'admin' || $user->role == 'editor';
});

Gate::define('show-product', function ($user, $product) {
    if ($user->role == 'admin') return true;
    if ($user->role == 'editor') return $product->user_id == $user->id;
    return false;
});

Gate::define('update-product', function ($user, $product) {
    if ($user->role == 'admin') return true;
    if ($user->role == 'editor') return $product->user_id == $user->id;
    return false;
});

Gate::define('delete-product', function ($user, $product) {
    if ($user->role == 'admin') return true;
    if ($user->role == 'editor') return $product->user_id == $user->id;
    return false;
});

/** Register policy End*/

        /** Register policy End*/

        // authentication start
        $this->app['auth']->viaRequest('api', function ($request) {
            if ($request->input('api_token')) {
                return User::where('api_token', $request->input('api_token'))->first();
            }
        });
        // authentication end
    }
}