<?php

    namespace Tests;

    use Exception;
    use Mockery;
    use Src\Application\UserRegisterService;
    use Src\Domain\Repositories\UserRepository;

    class RegisterControllerTest extends TestCase
    {
        /**
         * @test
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
         */
        public function givenInvalidEmailReturns409(): void
        {
            $mockRepo = Mockery::mock(UserRepository::class);
            $this->app->instance(UserRepository::class, $mockRepo);

            $response = $this->call('POST', '/register', ['email' => 'email invalido']);
            $this->assertEquals(400, $response->status());
            $this->seeJsonEquals(['error' => 'Invalid or missing "email" parameter.']);
        }
    }
