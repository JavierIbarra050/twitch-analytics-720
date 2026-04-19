<?php

namespace Src\Application;

use App\Exceptions\ConflictException;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;

class RegisterService
{
    public function __construct(private UserRepository $userRepo)
    {
    }

    public function register(string $email): User
    {
        if ($this->userRepo->isRegistered($email)) {
            throw new ConflictException();
        }

        $user = $this->userRepo->register($email);
        return $user;
    }
}
