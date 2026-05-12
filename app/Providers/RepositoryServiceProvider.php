<?php namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Class RepositoryServiceProvider
 *
 * @package App\Providers
 * @author  Ashish.Jain
 */
class RepositoryServiceProvider extends ServiceProvider
{

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('App\Repositories\Contract\AdminServicesInterface',
            'App\Repositories\Eloquent\AdminServicesRepository');

        $this->app->bind('App\Repositories\Contract\UserServicesInterface',
            'App\Repositories\Eloquent\UserServicesRepository');

        $this->app->bind('App\Repositories\Contract\BoatsNewUserInterface',
            'App\Repositories\Eloquent\BoatsNewUserRepository');

        $this->app->bind('App\Repositories\Parts\ManufacturerInterface',
            'App\Repositories\Parts\ManufacturerRepository');

        $this->app->bind('App\Repositories\Parts\CatalogInterface',
            'App\Repositories\Parts\CatalogRepository');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
