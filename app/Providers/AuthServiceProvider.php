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

        // Read all post: hanya editor dan admin
        Gate::define('read-post', function ($user) {
            return $user->role == 'editor' || $user->role == 'admin';
        });

        // Create post: hanya editor dan admin
        Gate::define('create-post', function ($user) {
            return $user->role == 'editor' || $user->role == 'admin';
        });

        // Read detail post: admin semua, editor hanya miliknya
        Gate::define('show-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } elseif ($user->role == 'editor') {
                return $post->user_id == $user->id;
            } else {
                return false;
            }
        });

        // Update post: admin semua, editor hanya miliknya
        Gate::define('update-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } elseif ($user->role == 'editor') {
                return $post->user_id == $user->id;
            } else {
                return false;
            }
        });

        // Delete post: admin semua, editor hanya miliknya
        Gate::define('delete-post', function ($user, $post) {
            if ($user->role == 'admin') {
                return true;
            } elseif ($user->role == 'editor') {
                return $post->user_id == $user->id;
            } else {
                return false;
            }
        });

        /** Register policy End */

        // authentication start
        $this->app['auth']->viaRequest('api', function ($request) {
            if ($request->input('api_token')) {
                return User::where('api_token', $request->input('api_token'))->first();
            }
        });
        // authentication end
    }
}