<?php

declare(strict_types=1);

namespace App\Identity\Application\Service;

interface DTOValidatorInterface
{
    public function validate(object $dto): void;
}