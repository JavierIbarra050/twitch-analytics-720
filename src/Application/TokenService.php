<?php

namespace Src\Application;

use Firebase\JWT\JWT;
use Illuminate\Support\Carbon;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;

class TokenService
{
    public function __construct(private UserRepository $userRepository)
    {
    }
    public function authenticate(User $user): bool
    {
        return $this->userRepository->isRegistered($user->getEmail(), $user->getApiKey());
    }

    /**
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function createJWT(User $user): void
    {
        $secret = env('JWT_SECRET', 'default-720');
        $payload = [
            "iss" => "twitch-analytics-720",
            "sub" => $user->getEmail(),
            "exp" => Carbon::now()->addDays(3)->timestamp,
        ];

        $token = JWT::encode($payload, $secret, 'HS256');
        $user->setJWT($token);
    }
}
