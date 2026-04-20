<?php

namespace Integration;

use Exception;
use Illuminate\Support\Facades\DB;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Mockery;
use Src\Domain\Repositories\UserRepository;
use Tests\TestCase;

class TokenIntegrationTest extends TestCase
{
    use DatabaseMigrations;

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidCredentialsReturns200WithToken(): void
    {
        $email = 'ejemplo@gmail.com';
        $apiKey = 'abcde12345abcde12345abcde12345ab';
        DB::table('users')->insert([
            'email' => $email,
            'api_key' => $apiKey,
        ]);

        $response = $this->call('POST', '/token', ['email' => $email, 'api_key' => $apiKey]);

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
        //not added to table users

        $response = $this->call(
            'POST',
            '/token',
            ['email' => 'test@email.com', 'api_key' => 'abcde12345abcde12345abcde12345ab']
        );

        $this->assertEquals(401, $response->status());
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenMissingParametersReturns400(): void
    {
        $email = 'ejemplo@gmail.com';
        $apiKey = 'abcde12345abcde12345abcde12345ab';
        DB::table('users')->insert([
            'email' => $email,
            'api_key' => $apiKey,
        ]);

        $response = $this->call('POST', '/token', ['email' => $email]);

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

        $response = $this->call('POST', '/token', ['email' => 'test@example.com', 'api_key' => 'any_key']);

        $this->assertEquals(500, $response->status());
    }
}
