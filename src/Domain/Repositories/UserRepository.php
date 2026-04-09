<?php

namespace Src\Domain\Repositories;

use Src\Domain\User;

interface UserRepository
{
    public function isRegistered(string $email, ?string $apiKey = null): bool;

    public function register(User $user): void;
}
