<?php

namespace Src\Infrastructure;

use Src\Domain\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class UserRepositoryDB implements UserRepository
{
    public function isRegistered(string $email): bool
    {
        $user = DB::select('SELECT email FROM users WHERE email = ?', [$email]);
        return !empty($user);
    }

    public function register(string $email, string $apiKey): void
    {
        DB::insert('INSERT INTO users (email, api_key) VALUES (?, ?)', [$email, $apiKey]);
    }
}
