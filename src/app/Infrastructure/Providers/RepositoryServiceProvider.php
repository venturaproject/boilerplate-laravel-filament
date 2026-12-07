<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use App\Domain\Customer\Repository\CustomerRepositoryInterface;
use App\Domain\Order\Repository\OrderRepositoryInterface;
use App\Domain\Product\Repository\ProductRepositoryInterface;
use App\Domain\User\Repository\UserActivityLogRepositoryInterface;
use App\Domain\User\Repository\UserRefreshTokenRepositoryInterface;
use App\Domain\User\Repository\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\EloquentCustomerRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentOrderRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentProductRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentUserActivityLogRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentUserRefreshTokenRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\App\Application\Shared\TransactionManager::class, \App\Infrastructure\Persistence\Eloquent\DatabaseTransactionManager::class);
        // Binding de repositorios

        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(UserRefreshTokenRepositoryInterface::class, EloquentUserRefreshTokenRepository::class);
        $this->app->bind(UserActivityLogRepositoryInterface::class, EloquentUserActivityLogRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, EloquentCustomerRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
    }

    public function boot(): void {}
}
