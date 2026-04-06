<?php

namespace Src\Domain\Repositories;
interface UserRepository
{
    public function isRegistered(string $email): bool;

    public function register(string $email, string $apiKey): void;
}
