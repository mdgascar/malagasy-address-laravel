<?php

declare(strict_types=1);

namespace Mdgascar\MalagasyAddress\Laravel\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ViewException;
use Mdgascar\MalagasyAddress\Laravel\BladeDirectives;
use Mdgascar\MalagasyAddress\Places\Places;

final class BladeTest extends TestCase
{
    private const string COMMUNE_CODE = 'MG11102430';
    private const string COMMUNE_PATH = 'Ankadinandriana, Antananarivo Avaradrano, Analamanga';
    private const string UNKNOWN_CODE = 'MG99';
    private const string DIRECTIVE = '@mgPlace($place)';

    public function testThePlaceDirectivePrintsANameWithItsParentsFromACode(): void
    {
        self::assertSame(self::COMMUNE_PATH, Blade::render(self::DIRECTIVE, ['place' => self::COMMUNE_CODE]));
    }

    public function testThePlaceDirectivePrintsANameWithItsParentsFromAPlace(): void
    {
        self::assertSame(self::COMMUNE_PATH, Blade::render(self::DIRECTIVE, ['place' => Places::find(self::COMMUNE_CODE)]));
    }

    public function testTheDirectiveCompilesToACallOnTheDirectivesClass(): void
    {
        self::assertSame(
            '<?php echo e(app(\\' . BladeDirectives::class . '::class)->place($place)); ?>',
            Blade::compileString(self::DIRECTIVE),
        );
    }

    public function testThePlaceDirectivePrintsNothingForNull(): void
    {
        self::assertSame('', Blade::render(self::DIRECTIVE, ['place' => null]));
    }

    public function testThePlaceDirectiveThrowsForAnUnknownCode(): void
    {
        $this->expectException(ViewException::class);
        $this->expectExceptionMessage('No place has the code ' . self::UNKNOWN_CODE . '.');

        Blade::render(self::DIRECTIVE, ['place' => self::UNKNOWN_CODE]);
    }
}
