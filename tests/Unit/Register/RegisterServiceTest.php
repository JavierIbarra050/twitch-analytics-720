<?php

namespace Tests\Unit\Register;

use App\Exceptions\ConflictException;
use Mockery;
use Src\Application\RegisterService;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;
use Tests\TestCase;

/**
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class RegisterServiceTest extends TestCase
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

        $registerService->register("existingEmail@gmail.com");
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenNewUserRegistersSuccessfully(): void
    {
        $user = new User("notExistingEmail@gmail.com");
        $user->createApiKey();

        $userRepositoryMock = Mockery::mock(UserRepository::class);

        $userRepositoryMock->shouldReceive("isRegistered")->with($user->getEmail())->once()->andReturn(false);

        $userRepositoryMock->shouldReceive('register')->once()->with("notExistingEmail@gmail.com")->andReturn($user);
        $registerService = new RegisterService($userRepositoryMock);

        $resultUser = $registerService->register("notExistingEmail@gmail.com");
        $this->assertNotNull($resultUser->getApiKey(), "La api_key debería haberse generado");
    }
}
