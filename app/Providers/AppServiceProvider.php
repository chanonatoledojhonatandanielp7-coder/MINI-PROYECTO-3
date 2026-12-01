<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Sale;
use App\Models\Ticket;

use App\Policies\UserPolicy;
use App\Policies\ProductPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\SalePolicy;
use App\Policies\TicketPolicy;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);

        Gate::policy(Product::class, ProductPolicy::class);

        Gate::policy(Category::class, CategoryPolicy::class);

        Gate::policy(Sale::class, SalePolicy::class);

        Gate::policy(Ticket::class, TicketPolicy::class);
    }
}
