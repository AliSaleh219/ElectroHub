<?php

declare(strict_types=1);

namespace App\Tests\Identity\Infrastructure\Validation;

use PHPUnit\Framework\TestCase;
use App\Identity\Infrastructure\Validation\SymfonyDTOValidator;
use App\Identity\Application\DTO\RegisterUserDTO;
use App\Identity\Application\Exception\DTOValidationException;
use Symfony\Component\Validator\Validation;

class SymfonyDTOValidatorTest extends TestCase
{
    public function testItValidatesDTO(): void
    {
        $validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();

        $dto = new RegisterUserDTO(
            'test@example.com',
            'StrongPass123!',
            'Ali',
            'Saleh',
            'ali.saleh'
        );
        $dtoValidator = new SymfonyDTOValidator($validator);
        $dtoValidator->validate($dto);
        $this->assertTrue(true);
    }
    public function testItThrowsExceptionWhenDTOIsInvalid(): void
    {
        $validator = Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();

        $dto = new RegisterUserDTO(
            'invalid-email',
            'weak',
            '',
            '',
            ''
        );
        $dtoValidator = new SymfonyDTOValidator($validator);

        try {
            $dtoValidator->validate($dto);
            $this->fail('Expected DTOValidationException was not thrown.');
        } catch (DTOValidationException $exception) {
            $errors = $exception->getErrors();

            $this->assertArrayHasKey('email', $errors);
            $this->assertArrayHasKey('password', $errors);
            $this->assertArrayHasKey('firstName', $errors);
            $this->assertArrayHasKey('lastName', $errors);
            $this->assertArrayHasKey('username', $errors);
        }
    }
}