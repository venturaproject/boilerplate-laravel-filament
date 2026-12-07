<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use App\Application\Customer\Query\GetCustomerByIdQuery;
use App\Application\Customer\Query\Handler\GetCustomerByIdHandler;
use App\Application\Customer\Query\Handler\ListCustomersHandler;
use App\Application\Customer\Query\ListCustomersQuery;
use App\Application\Order\Query\GetOrderByIdQuery;
use App\Application\Order\Query\Handler\GetOrderByIdHandler;
use App\Application\Order\Query\Handler\ListOrdersHandler;
use App\Application\Order\Query\ListOrdersQuery;
use App\Application\Product\Query\GetProductByIdQuery;
use App\Application\Product\Query\Handler\GetProductByIdHandler;
use App\Application\Product\Query\Handler\ListProductsHandler;
use App\Application\Product\Query\ListProductsQuery;
use App\Application\Shared\Bus\QueryBusInterface;
use App\Application\User\Query\GetUserByEmailQuery;
use App\Application\User\Query\GetUserByIdQuery;
use App\Application\User\Query\Handler\GetUserByEmailHandler;
use App\Application\User\Query\Handler\GetUserByIdHandler;
use App\Application\UserRefreshToken\Query\GetUserRefreshTokenByTokenQuery;
use App\Application\UserRefreshToken\Query\Handler\GetUserRefreshTokenByTokenHandler;
use App\Infrastructure\Bus\Query\QueryBus;
use Illuminate\Support\ServiceProvider;

class QueryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // QueryBus singleton
        $this->app->singleton(QueryBusInterface::class, fn(\Illuminate\Contracts\Foundation\Application $app) => new QueryBus([
            GetUserByIdQuery::class => $app->make(GetUserByIdHandler::class),
            GetUserByEmailQuery::class => $app->make(GetUserByEmailHandler::class),
            GetUserRefreshTokenByTokenQuery::class => $app->make(GetUserRefreshTokenByTokenHandler::class),

            GetCustomerByIdQuery::class => $app->make(GetCustomerByIdHandler::class),
            ListCustomersQuery::class => $app->make(ListCustomersHandler::class),

            GetProductByIdQuery::class => $app->make(GetProductByIdHandler::class),
            ListProductsQuery::class => $app->make(ListProductsHandler::class),

            GetOrderByIdQuery::class => $app->make(GetOrderByIdHandler::class),
            ListOrdersQuery::class => $app->make(ListOrdersHandler::class),
        ]));
    }

    public function boot(): void {}
}
