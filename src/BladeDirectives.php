<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel;

use Mdgascar\MalagasyAddress\Places\Place;
use Mdgascar\MalagasyAddress\Places\Places;

/**
 * What the Blade directives print. Each method takes the place or the code an app usually has at
 * hand, and prints `''` for `null` so optional columns need no `@if`.
 *
 * An unknown or badly written code throws `MalagasyAddressException`, like the core: a wrong value
 * in a view is a bug to see, not text to hide.
 */
final class BladeDirectives
{
    private const string NOTHING = '';

    /**
     * `@mgPlace($user->commune)` prints `Ankadinandriana, Antananarivo Avaradrano, Analamanga`.
     */
    public function place(Place|string|null $place): string
    {
        return $place === null ? self::NOTHING : Places::format($place instanceof Place ? $place->code : $place);
    }
}
