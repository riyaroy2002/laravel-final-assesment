<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Policies\{CategoryPolicy,PostPolicy};
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Post::class     => PostPolicy::class,
        Category::class => CategoryPolicy::class
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
