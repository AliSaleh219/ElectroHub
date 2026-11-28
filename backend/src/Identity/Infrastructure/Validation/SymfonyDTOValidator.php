<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Validation;

use App\Identity\Application\Service\DTOValidatorInterface;
use App\Identity\Application\Exception\DTOValidationException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class SymfonyDTOValidator implements DTOValidatorInterface
{
    public function __construct(
        private ValidatorInterface $validator
    ) {
    }   
    public function validate(object $dto): void
    {
        $violations = $this->validator->validate($dto);

        if ($violations->count() > 0) {
            $errors = [];

            foreach ($violations as $violation) {
                $field = $violation->getPropertyPath();

                $errors[$field][] = $violation->getMessage();
            }
            throw new DTOValidationException($errors);
        }
    }
}