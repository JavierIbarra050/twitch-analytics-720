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
    public function isRegistered(string $email, ?string $apiKey = null): bool
    {
        if ($apiKey === null) {
            $user = DB::select('SELECT email FROM users WHERE email = ?', [$email]);
            return !empty($user);
        }

        $resultado = DB::select(
            'SELECT * FROM usuarios WHERE email = ? AND api_key = ?',
            [$email, $apiKey]
        );

        return (!empty($resultado));
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function register(User $user): void
    {
        DB::insert('INSERT INTO users (email, api_key) VALUES (?, ?)', [$user->getEmail(), $user->getApiKey()]);
    }
}
