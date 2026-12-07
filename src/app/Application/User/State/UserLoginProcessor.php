<?php

declare(strict_types=1);

namespace App\Application\User\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\UserLoginCommand;
use App\Domain\User\ValueObject\LoginResult;
use Symfony\Component\HttpFoundation\Response;

/**
 * @implements ProcessorInterface<mixed, mixed>
 */
class UserLoginProcessor implements ProcessorInterface
{
    private CommandBusInterface $commandBus;

    public function __construct(CommandBusInterface $commandBus)
    {
        $this->commandBus = $commandBus;
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        /** @var array{login: string, password: string} $validated */
        $validated = request()->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $command = new UserLoginCommand($validated['login'], $validated['password']);
        $result = $this->commandBus->dispatch($command);

        if ($result instanceof LoginResult) {
            if ($result->isSuccess()) {
                return response()->json($result->getData());
            }
            return response()->json([
                'message' => $result->getErrorMessage(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);

        }

        return response()->json($result);
    }
}
