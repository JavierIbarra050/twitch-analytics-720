<?php

namespace Tests\Unit\Token;

use Mockery;
use Src\Application\TokenService;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;
use Tests\TestCase;

class TokenServiceTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidUserAuthenticateReturnsTrue(): void
    {
        $user = new User("test@email.com");

        $user->setApiKey("valida_api_key");

        $userRepositoryMock = Mockery::mock(UserRepository::class);

        $userRepositoryMock->shouldReceive("isRegistered")
            ->with($user->getEmail(), $user->getApiKey())->once()
            ->andReturn(true);

        $tokenService = new TokenService($userRepositoryMock);

        $result = $tokenService->authenticate($user);

        $this->assertTrue($result);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenInvalidUserAuthenticateReturnsFalse(): void
    {
        $user = new User("false@email.com");
        $user->setApiKey("wrong_api_key");

        $userRepositoryMock = Mockery::mock(UserRepository::class);

        $userRepositoryMock->shouldReceive("isRegistered")
            ->with($user->getEmail(), $user->getApiKey())->once()
            ->andReturn(false);

        $tokenService = new TokenService($userRepositoryMock);

        $result = $tokenService->authenticate($user);

        $this->assertFalse($result);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenCreateJWTIsCalledUserHasTokenAssigned(): void
    {

        putenv("JWT_SECRET=una_clave_larga_para_que_el_test_pase_sin_errores");

        $user = new User("test@email.com");

        $userRepositoryMock = Mockery::mock(UserRepository::class);

        $tokenService = new TokenService($userRepositoryMock);

        $tokenService->createJWT($user);

        $this->assertNotNull($user->getJwt());

        $this->assertCount(3, explode('.', $user->getJwt()));
    }
}
