<?php

namespace Tests\Unit\Search;

use App\Exceptions\BadRequestException;
use App\Validators\SearchCategoriesValidator;
use Illuminate\Http\Request;
use Tests\TestCase;

class SearchCategoriesValidatorTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidQueryDoesNotThrowException(): void
    {
        $request = Request::create('/search/categories', 'GET', ['query' => 'game_id']);

        SearchCategoriesValidator::validate($request);

        $this->addToAssertionCount(1);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenMissingQueryThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);

        $request = Request::create('/search/categories', 'GET', []);

        SearchCategoriesValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenEmptyQueryThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);

        $request = Request::create('/search/categories', 'GET', ['query' => '']);

        SearchCategoriesValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenQueryExceeding100CharactersThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);

        $request = Request::create('/search/categories', 'GET', ['query' => str_repeat('a', 101)]);

        SearchCategoriesValidator::validate($request);
    }
}
