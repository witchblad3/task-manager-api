<?php

namespace App\Providers;

use App\Repositories\Read\Task\TaskReadRepository;
use App\Repositories\Read\Task\TaskReadRepositoryInterface;
use App\Repositories\Write\Task\TaskWriteRepository;
use App\Repositories\Write\Task\TaskWriteRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TaskReadRepositoryInterface::class, TaskReadRepository::class);
        $this->app->bind(TaskWriteRepositoryInterface::class, TaskWriteRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
