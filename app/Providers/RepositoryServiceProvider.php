<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\OrderRepository;
use App\Repositories\Interfaces\DispensaryRepositoryInterface;
use App\Repositories\DispensaryRepository;
use App\Repositories\Interfaces\DoctorRepositoryInterface;
use App\Repositories\DoctorRepository;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use App\Repositories\CustomerRepository;
use App\Repositories\Interfaces\DiscountRepositoryInterface;
use App\Repositories\DiscountRepository;
use App\Repositories\Interfaces\ChatRepositoryInterface;
use App\Repositories\ChatRepository;
use App\Repositories\Interfaces\EmailRepositoryInterface;
use App\Repositories\EmailRepository;
use App\Repositories\Interfaces\ProductReviewRepositoryInterface;
use App\Repositories\ProductReviewRepository;
class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(DispensaryRepositoryInterface::class,DispensaryRepository::class);
        $this->app->bind(DoctorRepositoryInterface::class, DoctorRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(DiscountRepositoryInterface::class,DiscountRepository::class);
        $this->app->bind(ChatRepositoryInterface::class,ChatRepository::class);
        $this->app->bind(EmailRepositoryInterface::class,EmailRepository::class);
        $this->app->bind(ProductReviewRepositoryInterface::class, ProductReviewRepository::class);
}
}
