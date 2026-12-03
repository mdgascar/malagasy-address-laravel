<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Mdgascar\MalagasyAddress\Laravel\Casts\AsPlace;

/**
 * @property \Mdgascar\MalagasyAddress\Places\Place|null $commune
 */
final class Delivery extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['commune' => AsPlace::class];
    }
}
