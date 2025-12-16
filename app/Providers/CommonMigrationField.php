<?php

namespace App\Providers;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class CommonMigrationField extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Blueprint::macro('commonFields', function () {
            $this->integer('status')->default(1)->comment('1=>Active,2=>In Active');
            $this->integer('record_status')->default(1)->comment('1=>Active,2=>Deleted');
            $this->integer('deleted_by')->nullable();
            $this->string('deleted_at')->nullable();
    });
    }
}
