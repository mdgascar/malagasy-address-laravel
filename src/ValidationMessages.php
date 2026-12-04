<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel;

/**
 * Where the package's messages live: the `malagasy-address` translation namespace (lang/ in this
 * package, or lang/vendor/malagasy-address in the app).
 */
final class ValidationMessages
{
    public const string NAMESPACE = 'malagasy-address';

    private const string APP_KEY_PREFIX = 'validation.';
    private const string WITHIN_SUFFIX = '_within';

    /**
     * The message of a rule with its parameters: `mg_place:commune` has its own,
     * `mg_place_commune`, and one with a place to be inside has `mg_place_within`.
     *
     * @param array<mixed> $parameters
     */
    public static function messageName(string $rule, array $parameters): string
    {
        if (isset($parameters[1])) {
            return $rule . self::WITHIN_SUFFIX;
        }
        $parameter = $parameters[0] ?? null;

        return \is_string($parameter) && $parameter !== '' ? $rule . '_' . $parameter : $rule;
    }

    /**
     * The key Laravel gives a string rule's message when the app has not translated it, e.g.
     * `validation.mg_place`.
     */
    public static function appKey(string $rule): string
    {
        return self::APP_KEY_PREFIX . $rule;
    }

    /**
     * The translation key of a validation rule's message, e.g. `malagasy-address::validation.mg_place`.
     */
    public static function validationKey(string $rule): string
    {
        return self::NAMESPACE . '::validation.' . $rule;
    }
}
