<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Tests;

use Mdgascar\MalagasyAddress\Laravel\MalagasyAddressServiceProvider;
use Orchestra\Testbench\TestCase as Testbench;

abstract class TestCase extends Testbench
{
    /**
     * @param \Illuminate\Foundation\Application $app
     *
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [MalagasyAddressServiceProvider::class];
    }
}
