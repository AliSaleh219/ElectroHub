<?php

declare(strict_types=1);

namespace App\Identity\Application\Exception;

use RuntimeException;

final class DTOValidationException extends RuntimeException
{
    public function __construct(
        private array $errors
    ) {
        parent::__construct('DTO validation failed.');
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}