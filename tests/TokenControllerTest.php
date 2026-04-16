<?php

namespace Tests;

use Exception;
use Mockery;
use Src\Domain\Repositories\UserRepository;
use Src\Domain\User;

class TokenControllerTest extends TestCase
{

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidCredentialsReturns200WithToken(): void
    {
        $email = 'ejemplo@gmail.com';
        $apiKey = 'abcde12345abcde12345abcde12345ab';

        $mockRepo = Mockery::mock(UserRepository::class);
        $mockRepo->shouldReceive('isRegistered')->with($email, $apiKey)->andReturn(true);

        $this->app->instance(UserRepository::class, $mockRepo);

        $response = $this->call('POST', '/token', ['email' => $email, 'apiKey' => $apiKey]);

        $this->assertEquals(200, $response->status());
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('token', $data);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenInvalidCredentialsReturns401(): void
    {
        $mockRepo = Mockery::mock(UserRepository::class);
        $mockRepo->shouldReceive('isRegistered')->andReturn(false);
        $this->app->instance(UserRepository::class, $mockRepo);

        $response = $this->call('POST', '/token', ['email' => 'test@email.com', 'apiKey' => 'invalid_key']);

        $this->assertEquals(401, $response->status());
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenMissingParametersReturns400(): void
    {
        $mockRepo = Mockery::mock(UserRepository::class);
        $this->app->instance(UserRepository::class, $mockRepo);

        $response = $this->call('POST', '/token', ['email' => 'test@test.com']);


        $this->assertEquals(400, $response->status());
        $this->seeJsonEquals(['error' => 'Invalid or missing parameters.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function whenServiceFailsReturns500(): void
    {
        $mockRepo = Mockery::mock(UserRepository::class);

        $mockRepo->shouldReceive('isRegistered')->andThrow(new Exception("Error"));

        $this->app->instance(UserRepository::class, $mockRepo);

        $response = $this->call('POST', '/token', ['email' => 'test@example.com', 'apiKey' => 'any_key']);

        $this->assertEquals(500, $response->status());
    }
}
