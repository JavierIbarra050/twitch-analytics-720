<?php

namespace App\Providers;

use Src\Domain\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;
use Src\Infrastructure\UserRepositoryDB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            UserRepository::class,
            UserRepositoryDB::class
        );
    }
}
