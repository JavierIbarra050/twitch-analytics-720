<?php

namespace Src\Infrastructure;

use Src\Domain\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Src\Domain\User;

class UserRepositoryDB implements UserRepository
{
    /**
     * @param string $email
     * @param string|null $apiKey
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function isRegistered(string $email, ?string $apiKey = null): bool
    {
        if ($apiKey === null) {
            $user = DB::select('SELECT email FROM users WHERE email = ?', [$email]);
            return !empty($user);
        }
        $respuesta = DB::select('SELECT email FROM users WHERE email = ? AND api_key = ?', [$email, $apiKey]);
        return !empty($respuesta);
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function register(string $email): User
    {
        $user = new User($email);
        $user->createApiKey();

        DB::insert('INSERT INTO users (email, api_key) VALUES (?, ?)', [$user->getEmail(), $user->getApiKey()]);
        return $user;
    }
}
