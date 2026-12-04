<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Mdgascar\MalagasyAddress\Laravel\ValidationMessages;
use Mdgascar\MalagasyAddress\Places\Place;
use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use Mdgascar\MalagasyAddress\Places\Places;

/**
 * Passes for the code of a region, district, commune or fokontany of Madagascar (`MG11`,
 * `MG11102`, ...). Pass a level to accept only that level, e.g. a commune, and `within` to accept
 * only the places below a code, e.g. the communes of a district. Also available as the string rules
 * `mg_place`, `mg_place:commune` and `mg_place:commune,MG11102` (`mg_place:,MG11` for any level).
 *
 * Example: `['commune' => ['required', new MalagasyPlace(PlaceLevel::Commune, 'MG11102')]]`
 */
final readonly class MalagasyPlace implements ValidationRule
{
    public const string NAME = 'mg_place';

    /**
     * @param PlaceLevel|null $level only this level, or any when null
     * @param string|null     $within only the places below this place code, or anywhere when null
     */
    public function __construct(
        private ?PlaceLevel $level = null,
        private ?string $within = null,
    ) {}

    /**
     * The rule of the string form: `mg_place`, `mg_place:commune` or `mg_place:commune,MG11102`.
     *
     * @param array<mixed> $parameters
     */
    public static function fromParameters(array $parameters): self
    {
        $level = $parameters[0] ?? null;
        $within = $parameters[1] ?? null;

        return new self(
            \is_string($level) && $level !== '' ? PlaceLevel::from($level) : null,
            \is_string($within) ? $within : null,
        );
    }

    /**
     * Example: `(new MalagasyPlace(PlaceLevel::Commune))->passes('MG11')` is `false`.
     */
    public function passes(mixed $value): bool
    {
        $place = Places::tryFind($value);

        return $place !== null && $this->isOfLevel($place) && $this->isBelowWithin($place);
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!$this->passes($value)) {
            $fail(ValidationMessages::validationKey(ValidationMessages::messageName(self::NAME, $this->messageParameters())))->translate();
        }
    }

    /**
     * @return list<string>
     */
    private function messageParameters(): array
    {
        $level = $this->level?->value;
        if ($this->within !== null) {
            return [$level ?? '', $this->within];
        }

        return $level === null ? [] : [$level];
    }

    private function isOfLevel(Place $place): bool
    {
        return $this->level === null || $place->level === $this->level;
    }

    private function isBelowWithin(Place $place): bool
    {
        if ($this->within === null) {
            return true;
        }
        $within = Places::find($this->within)->code;

        return \in_array($within, array_map(static fn(Place $parent): string => $parent->code, $place->parents), true);
    }
}
