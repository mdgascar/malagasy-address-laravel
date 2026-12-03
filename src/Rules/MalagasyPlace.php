<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Mdgascar\MalagasyAddress\Laravel\ValidationMessages;
use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use Mdgascar\MalagasyAddress\Places\Places;

/**
 * Passes for the code of a region, district, commune or fokontany of Madagascar (`MG11`,
 * `MG11102`, ...). Pass a level to accept only that level, e.g. a commune. Also available as the
 * string rules `mg_place` and `mg_place:commune`.
 *
 * Example: `['commune' => ['required', new MalagasyPlace(PlaceLevel::Commune)]]`
 */
final readonly class MalagasyPlace implements ValidationRule
{
    public const string NAME = 'mg_place';

    /**
     * @param PlaceLevel|null $level only this level, or any when null
     */
    public function __construct(
        private ?PlaceLevel $level = null,
    ) {}

    /**
     * The rule of the string form: `mg_place` or `mg_place:commune`.
     *
     * @param array<mixed> $parameters
     */
    public static function fromParameters(array $parameters): self
    {
        $level = $parameters[0] ?? null;

        return new self(\is_string($level) ? PlaceLevel::from($level) : null);
    }

    /**
     * Example: `(new MalagasyPlace(PlaceLevel::Commune))->passes('MG11')` is `false`.
     */
    public function passes(mixed $value): bool
    {
        $place = Places::tryFind($value);

        return $place !== null && ($this->level === null || $place->level === $this->level);
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!$this->passes($value)) {
            $parameters = $this->level === null ? [] : [$this->level->value];
            $fail(ValidationMessages::validationKey(ValidationMessages::messageName(self::NAME, $parameters)))->translate();
        }
    }
}
