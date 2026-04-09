<?php

namespace Src\Domain\Repositories;

use Src\Domain\User;

interface UserRepository
{
    public function isRegistered(string $email): bool;

    public function register(User $user): void;
}
