<?php

namespace Tests;

use App\Exceptions\ConflictException;
use Src\Application\RegisterService;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;
use Mockery;

/**
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class UserRegisterServiceTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenExistingUserThrowsConflictException(): void
    {
        $user = new User("existingEmail@gmail.com");
        $userRepositoryMock = Mockery::mock(UserRepository::class);

        $userRepositoryMock->shouldReceive("isRegistered")->with($user->getEmail())->andReturn(true);

        $registerService = new RegisterService($userRepositoryMock);

        $this->expectException(ConflictException::class);

        $registerService->register($user);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenNewUserRegistersSuccessfully(): void
    {
        $user = new User("notExistingEmail@gmail.com");
        $userRepositoryMock = Mockery::mock(UserRepository::class);

        $userRepositoryMock->shouldReceive("isRegistered")->with($user->getEmail())->once()->andReturn(false);

        $userRepositoryMock->shouldReceive('register')->once()->with($user);

        $registerService = new RegisterService($userRepositoryMock);

        $registerService->register($user);

        $this->assertNotNull($user->getApiKey(), "La api_key debería haberse generado");
    }
}
