<?php

namespace Tests;

use App\Exceptions\BadRequestException;
use App\Validators\TokenParametersValidator;
use Illuminate\Http\Request;

class TokenParametersValidatorTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenMissingEmailThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);

        $request = Request::create('/token', 'POST', ['api_key' => 'abc123def456ghi789']);

        TokenParametersValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenMissingApiKeyThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);

        $request = Request::create('/token', 'POST', ['email' => 'test@example.com']);

        TokenParametersValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenInvalidEmailFormatThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);

        $request = Request::create('/token', 'POST', [
            'email' => 'invalid',
            'api_key' => 'abdb4783bddb3b',
        ]);

        TokenParametersValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidParametersDoesNotThrowsException(): void
    {

        $request = Request::create('/token', 'POST', [

            'email' => 'emailvalido@gmail.com',
            'api_key' => 'abdb4783bddb3b',
        ]);

        TokenParametersValidator::validate($request);

        $this->addToAssertionCount(1);
    }
}
