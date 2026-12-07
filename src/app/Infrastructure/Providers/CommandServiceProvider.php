<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use App\Application\Customer\Command\DeleteCustomerCommand;
use App\Application\Customer\Command\Handler\DeleteCustomerHandler;
use App\Application\Customer\Command\Handler\RegisterCustomerHandler;
use App\Application\Customer\Command\Handler\UpdateCustomerAddressHandler;
use App\Application\Customer\Command\RegisterCustomerCommand;
use App\Application\Customer\Command\UpdateCustomerAddressCommand;
use App\Application\Order\Command\AddOrderLineCommand;
use App\Application\Order\Command\CancelOrderCommand;
use App\Application\Order\Command\Handler\AddOrderLineHandler;
use App\Application\Order\Command\Handler\CancelOrderHandler;
use App\Application\Order\Command\Handler\PlaceOrderHandler;
use App\Application\Order\Command\Handler\RemoveOrderLineHandler;
use App\Application\Order\Command\Handler\UpdateOrderLineQuantityHandler;
use App\Application\Order\Command\PlaceOrderCommand;
use App\Application\Order\Command\RemoveOrderLineCommand;
use App\Application\Order\Command\UpdateOrderLineQuantityCommand;
use App\Application\Product\Command\AdjustStockCommand;
use App\Application\Product\Command\CreateProductCommand;
use App\Application\Product\Command\DeleteProductCommand;
use App\Application\Product\Command\Handler\AdjustStockHandler;
use App\Application\Product\Command\Handler\CreateProductHandler;
use App\Application\Product\Command\Handler\DeleteProductHandler;
use App\Application\Product\Command\Handler\RemoveProductImageHandler;
use App\Application\Product\Command\Handler\UpdateProductHandler;
use App\Application\Product\Command\Handler\UploadProductImageHandler;
use App\Application\Product\Command\RemoveProductImageCommand;
use App\Application\Product\Command\UpdateProductCommand;
use App\Application\Product\Command\UploadProductImageCommand;
use App\Application\Shared\Bus\CommandBusInterface;
use App\Application\User\Command\CreateUserCommand;
use App\Application\User\Command\DeleteUserCommand;
use App\Application\User\Command\Handler\CreateUserHandler;
use App\Application\User\Command\Handler\DeleteUserHandler;
use App\Application\User\Command\Handler\UpdateUserHandler;
use App\Application\User\Command\Handler\UserLoginHandler;
use App\Application\User\Command\UpdateUserCommand;
use App\Application\User\Command\UserLoginCommand;
use App\Application\UserRefreshToken\Command\Handler\UpdateUserRefreshTokenHandler;
use App\Application\UserRefreshToken\Command\Handler\UserRefreshTokenHandler;
use App\Application\UserRefreshToken\Command\UpdateUserRefreshTokenCommand;
use App\Application\UserRefreshToken\Command\UserRefreshTokenCommand;
use App\Infrastructure\Bus\Command\CommandBus;
use Illuminate\Support\ServiceProvider;

class CommandServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // CommandBus singleton
        $this->app->singleton(CommandBusInterface::class, fn(\Illuminate\Contracts\Foundation\Application $app) => new CommandBus([
            CreateUserCommand::class => $app->make(CreateUserHandler::class),
            \App\Application\User\Command\UpdateOwnProfileCommand::class => $app->make(\App\Application\User\Command\Handler\UpdateOwnProfileHandler::class),
            DeleteUserCommand::class => $app->make(DeleteUserHandler::class),
            UpdateUserCommand::class => $app->make(UpdateUserHandler::class),
            UserLoginCommand::class => $app->make(UserLoginHandler::class),
            UserRefreshTokenCommand::class => $app->make(UserRefreshTokenHandler::class),
            UpdateUserRefreshTokenCommand::class => $app->make(UpdateUserRefreshTokenHandler::class),

            RegisterCustomerCommand::class => $app->make(RegisterCustomerHandler::class),
            UpdateCustomerAddressCommand::class => $app->make(UpdateCustomerAddressHandler::class),
            DeleteCustomerCommand::class => $app->make(DeleteCustomerHandler::class),

            CreateProductCommand::class => $app->make(CreateProductHandler::class),
            UpdateProductCommand::class => $app->make(UpdateProductHandler::class),
            AdjustStockCommand::class => $app->make(AdjustStockHandler::class),
            UploadProductImageCommand::class => $app->make(UploadProductImageHandler::class),
            RemoveProductImageCommand::class => $app->make(RemoveProductImageHandler::class),
            DeleteProductCommand::class => $app->make(DeleteProductHandler::class),

            AddOrderLineCommand::class => $app->make(AddOrderLineHandler::class),
            UpdateOrderLineQuantityCommand::class => $app->make(UpdateOrderLineQuantityHandler::class),
            RemoveOrderLineCommand::class => $app->make(RemoveOrderLineHandler::class),
            PlaceOrderCommand::class => $app->make(PlaceOrderHandler::class),
            CancelOrderCommand::class => $app->make(CancelOrderHandler::class),
        ], $app->make(\App\Application\Shared\TransactionManager::class)));
    }

    public function boot(): void {}
}
