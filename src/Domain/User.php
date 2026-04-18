<?php

namespace Src\Domain;

class User
{
    private $apiKey;
    private $jwt;
    public function __construct(private string $email)
    {
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @return mixed
     */
    public function getApiKey()
    {
        return $this->apiKey;
    }

    /**
     * @param mixed $apiKey
     */
    public function setApiKey(string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }

    public function createApiKey(): void
    {
        $this->apiKey = bin2hex(random_bytes(16));
    }

    /**
     * @return mixed
     */
    public function getJwt()
    {
        return $this->jwt;
    }

    /**
     * @param mixed $jwt
     */
    public function setJwt($jwt): void
    {
        $this->jwt = $jwt;
    }
}
