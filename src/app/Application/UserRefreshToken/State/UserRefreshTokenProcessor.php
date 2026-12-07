<?php

declare(strict_types=1);

namespace App\Application\UserRefreshToken\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\UserRefreshToken\Command\UserRefreshTokenCommand;
use App\Application\UserRefreshToken\Dto\UserRefreshTokenDto;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * @implements ProcessorInterface<mixed, JsonResponse>
 */
class UserRefreshTokenProcessor implements ProcessorInterface
{
    private CommandBusInterface $commandBus;

    public function __construct(CommandBusInterface $commandBus)
    {
        $this->commandBus = $commandBus;
    }

    /**
     * @param  UserRefreshTokenDto  $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): JsonResponse
    {
        $refreshToken = $data->refreshToken ?? null;

        if (! $refreshToken) {
            throw new BadRequestHttpException('El refresh token es requerido.');
        }

        $command = new UserRefreshTokenCommand($refreshToken);

        $result = $this->commandBus->dispatch($command);

        return response()->json($result);
    }
}
