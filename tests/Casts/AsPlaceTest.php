<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Tests\Casts;

use Mdgascar\MalagasyAddress\ErrorCode;
use Mdgascar\MalagasyAddress\Laravel\Tests\Fixtures\Delivery;
use Mdgascar\MalagasyAddress\Laravel\Tests\TestCase;
use Mdgascar\MalagasyAddress\MalagasyAddressException;
use Mdgascar\MalagasyAddress\Places\Place;
use Mdgascar\MalagasyAddress\Places\PlaceLevel;
use Mdgascar\MalagasyAddress\Places\Places;

final class AsPlaceTest extends TestCase
{
    private const string COMMUNE_CODE = 'MG11102430';
    private const string COMMUNE_NAME = 'Ankadinandriana';
    private const string UNKNOWN_CODE = 'MG99';
    private const int NOT_TEXT = 11102;
    private const int PARENT_COUNT = 2;

    public function testACodeIsStoredAsTheCodeAndReadAsAPlaceWithItsParents(): void
    {
        $delivery = new Delivery(['commune' => self::COMMUNE_CODE]);

        self::assertSame(self::COMMUNE_CODE, $delivery->getAttributes()['commune']);
        self::assertInstanceOf(Place::class, $delivery->commune);
        self::assertSame(self::COMMUNE_NAME, $delivery->commune->name);
        self::assertSame(PlaceLevel::Commune, $delivery->commune->level);
        self::assertCount(self::PARENT_COUNT, $delivery->commune->parents);
    }

    public function testAPlaceObjectIsStoredAsItsCode(): void
    {
        $delivery = new Delivery(['commune' => Places::find(self::COMMUNE_CODE)]);

        self::assertSame(self::COMMUNE_CODE, $delivery->getAttributes()['commune']);
    }

    public function testNullStaysNull(): void
    {
        $delivery = new Delivery(['commune' => null]);

        self::assertNull($delivery->getAttributes()['commune']);
        self::assertNull($delivery->commune);
    }

    public function testAnUnknownCodeThrowsBeforeReachingTheDatabase(): void
    {
        $this->assertErrorCode(ErrorCode::UnknownPlace, static fn(): Delivery => new Delivery(['commune' => self::UNKNOWN_CODE]));
    }

    public function testANonTextPlaceThrowsInvalidType(): void
    {
        $this->assertErrorCode(ErrorCode::InvalidType, static fn(): Delivery => new Delivery(['commune' => self::NOT_TEXT]));
    }

    private function assertErrorCode(ErrorCode $expected, \Closure $action): void
    {
        try {
            $action();
            self::fail('Expected MalagasyAddressException');
        } catch (MalagasyAddressException $exception) {
            self::assertSame($expected, $exception->errorCode);
        }
    }
}
