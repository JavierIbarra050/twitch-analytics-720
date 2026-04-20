<?php

namespace Integration;

use Exception;
use Illuminate\Support\Facades\DB;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Mockery;
use Src\Domain\Repositories\UserRepository;
use Tests\TestCase;

class RegisterIntegrationTest extends TestCase
{
    use DatabaseMigrations;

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
        $response = $this->call('POST', '/register', []);

        $this->assertEquals(400, $response->status());
        $this->seeJsonEquals(['error' => 'Invalid or missing "email" parameter.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenExistingEmailReturns409(): void
    {
        $email = 'ejemplo@gmail.com';
        $apiKey = 'abcde12345abcde12345abcde12345ab';

        DB::table('users')->insert([
            'email' => $email,
            'api_key' => $apiKey,
        ]);

        $response = $this->call('POST', '/register', ['email' => 'ejemplo@gmail.com']);
        $this->assertEquals(409, $response->status());
        $this->seeJsonEquals(['error' => 'Email already registered.']);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidEmailRegistersReturns201(): void
    {
        $response = $this->call('POST', '/register', ['email' => 'test@email.com']);

        $this->assertEquals(201, $response->status());
        $this->seeInDatabase('users', ['email' => 'test@email.com']);
    }
}
