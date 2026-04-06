<?php

namespace Src\Application;

use App\Exceptions\ConflictException;
use Src\Domain\Repositories\UserRepository;

class UserRegisterService
{


    public function __construct(private UserRepository $userRepo)
    {
    }

    public function register(string $email): void
    {
        if($this->userRepo->isRegistered($email)) throw new ConflictException();
        $apiKey = bin2hex(random_bytes(16));
        $this->userRepo->register($email, $apiKey);

    }
}
