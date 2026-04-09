<?php

namespace Src\Application;

use App\Exceptions\ConflictException;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;

class UserRegisterService
{
    public function __construct(private UserRepository $userRepo)
    {
    }

    public function register(User $user): void
    {
        if ($this->userRepo->isRegistered($user->getEmail())) {
            throw new ConflictException();
        }

        $apiKey = bin2hex(random_bytes(16));
        $user->setApiKey($apiKey);

        $this->userRepo->register($user);
    }
}
