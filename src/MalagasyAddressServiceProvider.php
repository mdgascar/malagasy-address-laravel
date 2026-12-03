<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel;

use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Validator;
use Mdgascar\MalagasyAddress\Laravel\Rules\MalagasyPlace;

/**
 * Registered automatically by Laravel package discovery.
 */
final class MalagasyAddressServiceProvider extends ServiceProvider
{
    /** `vendor:publish` tag of the translations. */
    public const string LANG_TAG = ValidationMessages::NAMESPACE . '-lang';

    private const string LANG_DIR = __DIR__ . '/../lang';

    /** Blade directive name => BladeDirectives method. */
    private const array DIRECTIVES = ['mgPlace' => 'place'];

    public function register(): void
    {
        $this->app->singleton(BladeDirectives::class);
    }

    public function boot(): void
    {
        $this->publishes([self::LANG_DIR => $this->app->langPath('vendor/' . ValidationMessages::NAMESPACE)], self::LANG_TAG);
        $this->loadTranslationsFrom(self::LANG_DIR, ValidationMessages::NAMESPACE);
        $this->callAfterResolving(ValidationFactory::class, $this->registerRules(...));
        foreach (self::DIRECTIVES as $directive => $method) {
            Blade::directive($directive, static fn(string $expression): string => self::echo($method, $expression));
        }
    }

    private static function echo(string $method, string $expression): string
    {
        return \sprintf('<?php echo e(app(\\%s::class)->%s(%s)); ?>', BladeDirectives::class, $method, $expression);
    }

    /**
     * The string rule uses the rule object, so both forms always agree.
     */
    private function registerRules(ValidationFactory $validation): void
    {
        $validation->extend(
            MalagasyPlace::NAME,
            static fn(string $attribute, mixed $value, array $parameters): bool => MalagasyPlace::fromParameters($parameters)->passes($value),
        );
        $validation->replacer(MalagasyPlace::NAME, self::defaultMessage(...));
    }

    /**
     * Laravel gives a string rule's message precedence to the app (custom messages, then
     * `validation.<rule>`); when the app has none, the message is still the bare key, and
     * this swaps in the package translation instead.
     *
     * @param array<mixed> $parameters
     */
    private static function defaultMessage(string $message, string $attribute, string $rule, array $parameters, Validator $validator): string
    {
        if ($message !== ValidationMessages::appKey($rule)) {
            return $message;
        }
        $translated = $validator->getTranslator()->get(ValidationMessages::validationKey(ValidationMessages::messageName($rule, $parameters)));

        return $validator->makeReplacements(\is_string($translated) ? $translated : $message, $attribute, $rule, $parameters);
    }
}
