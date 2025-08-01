<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;


use App\Repositories\UtilisateurRepository;
use App\Repositories\Interfaces\UtilisateurRepositoryInterface;

use App\Repositories\EmployeRepository;
use App\Repositories\Interfaces\EmployeRepositoryInterface;

use App\Repositories\PosteRepository;
use App\Repositories\Interfaces\PosteRepositoryInterface;

use App\Repositories\PresenceRepository;
use App\Repositories\Interfaces\PresenceRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
        
         $this->app->bind(EmployeRepositoryInterface::class, EmployeRepository::class);
         $this->app->bind(PresenceRepositoryInterface::class, PresenceRepository::class);
         $this->app->bind(PosteRepositoryInterface::class, PosteRepository::class);
         $this->app->bind(UtilisateurRepositoryInterface::class, UtilisateurRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
