<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Controller;

use App\Identity\Application\UseCase\RegisterUserUseCase;
use App\Identity\Application\DTO\RegisterUserDTO;
use App\Identity\Application\Exception\DTOValidationException;
use App\Identity\Application\Exception\EmailAlreadyExistsException;
use App\Identity\Application\Exception\UsernameAlreadyExistsException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\Routing\Attribute\Route;

class RegisterUserController
{
    public function __construct(
        private RegisterUserUseCase $registerUserUseCase
    ) {
    }

    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function __invoke(Request $request): Response
    {
        try {
            $data = $request->toArray();
        } catch (JsonException $exception) {
            return new JsonResponse([
                'error' => 'Invalid JSON payload.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $requiredFields = [
            'email',
            'password',
            'firstName',
            'lastName',
            'username',
        ];

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data) || !is_string($data[$field])) {
                return new JsonResponse([
                    'error' => 'Invalid input',
                    'field' => $field,
                ],
                    Response::HTTP_UNPROCESSABLE_ENTITY,
                );
            }
        }

        $dto = new RegisterUserDTO(
            email: $data['email'],
            password: $data['password'],
            firstName: $data['firstName'],
            lastName: $data['lastName'],
            username: $data['username']
        );

        try {
            $this->registerUserUseCase->execute($dto);
        } catch (DTOValidationException $exception) {
            return new JsonResponse([
                'errors' => $exception->getErrors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (
            EmailAlreadyExistsException |
            UsernameAlreadyExistsException $exception
        ) {
            return new JsonResponse([
                'error' => $exception->getMessage(),
            ], Response::HTTP_CONFLICT);
        }

        return new Response(status: Response::HTTP_CREATED);
    }
}