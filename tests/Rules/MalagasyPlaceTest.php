<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Tests\Rules;

use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Mdgascar\MalagasyAddress\Laravel\Rules\MalagasyPlace;
use Mdgascar\MalagasyAddress\Laravel\Tests\TestCase;
use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use PHPUnit\Framework\Attributes\DataProvider;

final class MalagasyPlaceTest extends TestCase
{
    private const string FIELD = 'field';
    private const string REGION_CODE = 'MG11';
    private const string COMMUNE_CODE = 'MG11102430';
    private const string UNKNOWN_PLACE_CODE = 'MG99';
    private const string DISTRICT_CODE = 'MG11102';
    private const string OTHER_DISTRICT_CODE = 'MG11103';
    private const string WITHIN_COMMUNE_RULE = MalagasyPlace::NAME . ':commune,' . self::DISTRICT_CODE;
    private const string WITHIN_ANY_LEVEL_RULE = MalagasyPlace::NAME . ':,' . self::DISTRICT_CODE;
    private const string WITHIN_MESSAGE_EN = 'The field field must be a valid code of a Malagasy place inside the chosen area.';
    private const string WITHIN_MESSAGE_FR = 'Le champ field doit être un code de lieu malgache valide dans la zone choisie.';
    private const string COMMUNE_RULE = MalagasyPlace::NAME . ':commune';
    private const string PLACE_MESSAGE_EN = 'The field field must be a valid code of a Malagasy place.';
    private const string COMMUNE_MESSAGE_EN = 'The field field must be a valid code of a Malagasy commune.';
    private const string COMMUNE_MESSAGE_FR = 'Le champ field doit être un code de commune malgache valide.';

    /**
     * @return iterable<string, array{mixed, mixed, bool}>
     */
    public static function cases(): iterable
    {
        foreach (['string rule' => MalagasyPlace::NAME, 'rule object' => new MalagasyPlace()] as $form => $rule) {
            yield "place {$form}, region" => [$rule, self::REGION_CODE, true];
            yield "place {$form}, commune" => [$rule, self::COMMUNE_CODE, true];
            yield "place {$form}, unknown code" => [$rule, self::UNKNOWN_PLACE_CODE, false];
            yield "place {$form}, not text" => [$rule, [self::REGION_CODE], false];
        }
        foreach (['string rule' => self::COMMUNE_RULE, 'rule object' => new MalagasyPlace(PlaceLevel::Commune)] as $form => $rule) {
            yield "commune {$form}, a commune" => [$rule, self::COMMUNE_CODE, true];
            yield "commune {$form}, a region" => [$rule, self::REGION_CODE, false];
        }
        $withinForms = [
            'string rule' => self::WITHIN_COMMUNE_RULE,
            'rule object' => new MalagasyPlace(PlaceLevel::Commune, self::DISTRICT_CODE),
            'other district' => new MalagasyPlace(PlaceLevel::Commune, self::OTHER_DISTRICT_CODE),
        ];
        foreach ($withinForms as $form => $rule) {
            yield "within {$form}, its commune" => [$rule, self::COMMUNE_CODE, $form !== 'other district'];
            yield "within {$form}, the district itself" => [$rule, self::DISTRICT_CODE, false];
            yield "within {$form}, a region" => [$rule, self::REGION_CODE, false];
        }
        yield 'within any level string rule, its commune' => [self::WITHIN_ANY_LEVEL_RULE, self::COMMUNE_CODE, true];
        yield 'within any level string rule, the district itself' => [self::WITHIN_ANY_LEVEL_RULE, self::DISTRICT_CODE, false];
    }

    /**
     * @return iterable<string, array{mixed, string, string}>
     */
    public static function messages(): iterable
    {
        yield 'place string rule, en' => [MalagasyPlace::NAME, 'en', self::PLACE_MESSAGE_EN];
        yield 'place rule object, en' => [new MalagasyPlace(), 'en', self::PLACE_MESSAGE_EN];
        yield 'commune string rule, en' => [self::COMMUNE_RULE, 'en', self::COMMUNE_MESSAGE_EN];
        yield 'commune rule object, en' => [new MalagasyPlace(PlaceLevel::Commune), 'en', self::COMMUNE_MESSAGE_EN];
        yield 'within string rule, en' => [self::WITHIN_COMMUNE_RULE, 'en', self::WITHIN_MESSAGE_EN];
        yield 'within rule object, en' => [new MalagasyPlace(null, self::DISTRICT_CODE), 'en', self::WITHIN_MESSAGE_EN];
        yield 'within rule object, fr' => [new MalagasyPlace(PlaceLevel::Commune, self::DISTRICT_CODE), 'fr', self::WITHIN_MESSAGE_FR];
        yield 'commune string rule, fr' => [self::COMMUNE_RULE, 'fr', self::COMMUNE_MESSAGE_FR];
    }

    #[DataProvider('cases')]
    public function testEachRulePassesOrFailsInBothForms(mixed $rule, mixed $value, bool $passes): void
    {
        self::assertSame($passes, !$this->validate($value, $rule)->fails());
    }

    #[DataProvider('messages')]
    public function testTheMessageFollowsTheAppLocale(mixed $rule, string $locale, string $message): void
    {
        $this->app?->setLocale($locale);

        self::assertSame([$message], $this->validate('x', $rule)->errors()->get(self::FIELD));
    }

    public function testAnAppCustomMessageWins(): void
    {
        $validator = Validator::make(
            [self::FIELD => self::UNKNOWN_PLACE_CODE],
            [self::FIELD => MalagasyPlace::NAME],
            [self::FIELD . '.' . MalagasyPlace::NAME => 'Bad :attribute.'],
        );

        self::assertSame(['Bad field.'], $validator->errors()->get(self::FIELD));
    }

    public function testAnAppTranslationForTheStringRuleWins(): void
    {
        Lang::addLines(['validation.' . MalagasyPlace::NAME => 'App :attribute.'], 'en');

        self::assertSame(['App field.'], $this->validate('x', MalagasyPlace::NAME)->errors()->get(self::FIELD));
    }

    private function validate(mixed $value, mixed $rule): ValidatorContract
    {
        $validator = Validator::make([self::FIELD => $value], [self::FIELD => $rule]);
        $validator->fails();

        return $validator;
    }
}
