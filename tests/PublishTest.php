<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Tests;

use Illuminate\Support\ServiceProvider;
use Mdgascar\MalagasyAddress\Laravel\MalagasyAddressServiceProvider;

final class PublishTest extends TestCase
{
    public function testTheTranslationsCanBePublished(): void
    {
        $lang = ServiceProvider::pathsToPublish(MalagasyAddressServiceProvider::class, MalagasyAddressServiceProvider::LANG_TAG);

        self::assertSame([lang_path('vendor/malagasy-address')], array_values($lang));
    }
}
