<?php

namespace Src\Infrastructure;

use Src\Domain\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Src\Domain\User;

class UserRepositoryDB implements UserRepository
{
    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function isRegistered(string $email): bool
    {
        $user = DB::select('SELECT email FROM users WHERE email = ?', [$email]);
        return !empty($user);
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function register(User $user): void
    {
        DB::insert('INSERT INTO users (email, api_key) VALUES (?, ?)', [$user->getEmail(), $user->getApiKey()]);
    }
}
