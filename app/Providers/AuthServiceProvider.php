<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Design;
use App\Models\Folder;
use App\Models\Lowerthird;
use App\Policies\BrandPolicy;
use App\Policies\DesignPolicy;
use App\Policies\FolderPolicy;
use App\Policies\LowerthirdPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Brand::class => BrandPolicy::class,
        Folder::class => FolderPolicy::class,
        Lowerthird::class => LowerthirdPolicy::class,
        Design::class => DesignPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}