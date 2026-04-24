<?php

namespace Tests\Unit\Register;

use App\Exceptions\BadRequestException;
use App\Validators\RegisterValidator;
use Illuminate\Http\Request;
use Tests\TestCase;

class RegisterValidatorTest extends TestCase
{
    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenEmptyEmailThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);
        $request = Request::create('/register', 'POST', []);
        RegisterValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenInvalidEmailThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);
        $request = Request::create('/register', 'POST', ['email' => 'invalid']);
        RegisterValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenEmailExceeding255CharactersThrowsBadRequestException(): void
    {
        $this->expectException(BadRequestException::class);
        $email = str_repeat('a', 250) . '@gmail.com';
        $request = Request::create('/register', 'POST', ['email' => $email]);
        RegisterValidator::validate($request);
    }

    /**
     * @test
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function givenValidEmailDoesNotThrowsBadRequestException(): void
    {
        $request = Request::create('/register', 'POST', ['email' => 'valid.email@email.com']);
        RegisterValidator::validate($request);
        $this->addToAssertionCount(1);
    }
}
