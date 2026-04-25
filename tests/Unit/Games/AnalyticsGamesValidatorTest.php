<?php

namespace Tests\Unit\Games;

use App\Exceptions\BadRequestException;
use App\Validators\AnalyticsGamesValidator;
use Illuminate\Http\Request;
use Tests\TestCase;

class AnalyticsGamesValidatorTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidLimitDoesNotThrowException(): void
    {
        $request = Request::create('/analytics/games', 'GET', ['limit' => 2]);

        AnalyticsGamesValidator::validate($request);

        $this->addToAssertionCount(1);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenEmptyLimitDoesNotThrowException(): void
    {
        $request = Request::create('/analytics/games', 'GET', []);

        AnalyticsGamesValidator::validate($request);

        $this->addToAssertionCount(1);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenLimitAboveMaximumThrowsBadRequestException(): void
    {
        $request = Request::create('/analytics/games', 'GET', ['limit' => 10]);
        $this->expectException(BadRequestException::class);
        AnalyticsGamesValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenInvalidTypeLimitThrowsBadRequestException(): void
    {
        $request = Request::create('/analytics/games', 'GET', ['limit' => 'invalid']);

        $this->expectException(BadRequestException::class);

        AnalyticsGamesValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenLimitZeroThrowsBadRequestException(): void
    {
        $request = Request::create('/analytics/games', 'GET', ['limit' => 0]);

        $this->expectException(BadRequestException::class);

        AnalyticsGamesValidator::validate($request);
    }
}
