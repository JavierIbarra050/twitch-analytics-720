<?php

namespace Tests;

use Exception;
use Mockery;
use Src\Application\UserRegisterService;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;

class RegisterControllerTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenDatabaseNotWorkingReturns500(): void
    {
        $mockRepo = Mockery::mock(UserRepository::class);

        $mockRepo->shouldReceive('isRegistered')->andThrow(new Exception("Database connection failed"));

        $this->app->instance(UserRepository::class, $mockRepo);

        $response = $this->call('POST', '/register', ['email' => 'test@example.com']);

        $this->assertEquals(500, $response->status());
        $this->seeJsonEquals(['error' => 'Internal server error.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenMissingEmailReturns400(): void
    {
        $mockRepo = Mockery::mock(UserRepository::class);
        $this->app->instance(UserRepository::class, $mockRepo);

        $response = $this->call('POST', '/register', []);

        $this->assertEquals(400, $response->status());
        $this->seeJsonEquals(['error' => 'Invalid or missing "email" parameter.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenInvalidEmailReturns409(): void
    {
        $mockRepo = Mockery::mock(UserRepository::class);
        $this->app->instance(UserRepository::class, $mockRepo);

        $response = $this->call('POST', '/register', ['email' => 'email invalido']);
        $this->assertEquals(400, $response->status());
        $this->seeJsonEquals(['error' => 'Invalid or missing "email" parameter.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidEmailRegistersReturns201(): void
    {
        $mockRepo = Mockery::mock(UserRepository::class);
        $this->app->instance(UserRepository::class, $mockRepo);

        $mockRepo->shouldReceive('isRegistered')->with('test@email.com')->andReturn(false);
        $mockRepo->shouldReceive('register')->with(Mockery::type(User::class))->once();

        $response = $this->call('POST', '/register', ['email' => 'test@email.com']);

        echo $response->getContent();
        $this->assertEquals(201, $response->status());
    }
}
