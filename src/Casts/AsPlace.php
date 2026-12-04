<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Mdgascar\MalagasyAddress\ErrorCode;
use Mdgascar\MalagasyAddress\MalagasyAddressException;
use Mdgascar\MalagasyAddress\Places\Place;
use Mdgascar\MalagasyAddress\Places\Places;

/**
 * Stores a place as its code (`MG11102`) and reads it back as a `Place` with its parents.
 * Assigning a code looks it up, so an unknown code throws before it reaches the database:
 * validate input with `mg_place` first.
 *
 * Example: `protected function casts(): array { return ['commune' => AsPlace::class]; }`
 *
 * @implements CastsAttributes<Place, Place|string>
 */
final class AsPlace implements CastsAttributes
{
    /**
     * @param array<string, mixed> $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Place
    {
        return $value === null ? null : self::toPlace($value);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return $value === null ? null : self::toPlace($value)->code;
    }

    private static function toPlace(mixed $value): Place
    {
        return match (true) {
            $value instanceof Place => $value,
            \is_string($value) => Places::find($value),
            default => throw new MalagasyAddressException(
                ErrorCode::InvalidType,
                \sprintf('A place must be a Place or a code, got %s.', get_debug_type($value)),
            ),
        };
    }
}
