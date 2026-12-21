<?php

declare(strict_types=1);

namespace DotTest\Twig\Extension;

use DateTime;
use DateTimeImmutable;
use DateTimeZone;
use Dot\Twig\Extension\DateExtension;
use Exception;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Extension\CoreExtension;
use Twig\Loader\ArrayLoader;
use Twig\TwigFilter;

use function array_map;

class DateExtensionTest extends TestCase
{
    private DateExtension $extension;
    private Environment $env;

    protected function setUp(): void
    {
        $this->extension = new DateExtension();
        $this->env       = new Environment(new ArrayLoader([]));
        $this->env->getExtension(CoreExtension::class)->setTimezone('UTC');
    }

    public function testFilterNames(): void
    {
        $names = array_map(
            static fn (TwigFilter $filter): string => $filter->getName(),
            $this->extension->getFilters()
        );

        $this->assertSame(['time_diff'], $names);
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function differenceProvider(): iterable
    {
        yield 'one year ago' => ['2023-02-20 10:00:00', '2024-02-20 10:00:00', '1 year ago'];
        yield 'two years ago' => ['2022-02-20 10:00:00', '2024-02-20 10:00:00', '2 years ago'];
        yield 'one month ago' => ['2024-01-20 10:00:00', '2024-02-20 10:00:00', '1 month ago'];
        yield 'two days ago' => ['2024-02-18 10:00:00', '2024-02-20 10:00:00', '2 days ago'];
        yield 'one hour ago' => ['2024-02-20 09:00:00', '2024-02-20 10:00:00', '1 hour ago'];
        yield 'five minutes ago' => ['2024-02-20 09:55:00', '2024-02-20 10:00:00', '5 minutes ago'];
        yield 'one second ago' => ['2024-02-20 09:59:59', '2024-02-20 10:00:00', '1 second ago'];
        yield 'in two days' => ['2024-02-22 10:00:00', '2024-02-20 10:00:00', 'in 2 days'];
        yield 'in one minute' => ['2024-02-20 10:01:00', '2024-02-20 10:00:00', 'in 1 minute'];
        yield 'largest unit only' => ['2024-02-18 08:30:00', '2024-02-20 10:00:00', '2 days ago'];
        yield 'equal dates' => ['2024-02-20 10:00:00', '2024-02-20 10:00:00', ''];
        yield 'timestamps' => ['1700000000', '1700000060', '1 minute ago'];
    }

    /**
     * @throws Exception
     */
    #[DataProvider('differenceProvider')]
    public function testDiff(string $date, string $now, string $expected): void
    {
        $this->assertSame($expected, $this->extension->diff($this->env, $date, $now));
    }

    #[DataProvider('differenceProvider')]
    public function testFilterInTemplate(string $date, string $now, string $expected): void
    {
        $twig = new Environment(new ArrayLoader(['test' => '{{ date|time_diff(now) }}']));
        $twig->getExtension(CoreExtension::class)->setTimezone('UTC');
        $twig->addExtension($this->extension);

        $this->assertSame($expected, $twig->render('test', ['date' => $date, 'now' => $now]));
    }

    /**
     * @throws Exception
     */
    public function testDiffAcceptsDateTimeObjectsAndDoesNotChangeThem(): void
    {
        $date = new DateTime('2024-02-18 10:00:00', new DateTimeZone('UTC'));
        $now  = new DateTimeImmutable('2024-02-20 10:00:00', new DateTimeZone('UTC'));

        $this->assertSame('2 days ago', $this->extension->diff($this->env, $date, $now, 'Europe/Bucharest'));
        $this->assertSame('UTC', $date->getTimezone()->getName());
    }

    /**
     * @throws Exception
     */
    public function testDiffWithNullDateUsesNow(): void
    {
        $this->assertSame('', $this->extension->diff($this->env, null, null));
        $this->assertSame('', $this->extension->diff($this->env, 'now', 'NOW'));
    }

    /**
     * @throws Exception
     */
    public function testDiffWithTimezoneObject(): void
    {
        $this->assertSame(
            '1 hour ago',
            $this->extension->diff($this->env, '2024-02-20 09:00:00', '2024-02-20 10:00:00', new DateTimeZone('UTC'))
        );
    }

    public function testDiffWithInvalidDateFails(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unexpected character');

        $this->extension->diff($this->env, '2023-23-3322');
    }

    public function testDiffWithUnknownTimezoneFails(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('The timezone could not be found in the database');

        $this->extension->diff($this->env, 'asdas');
    }

    public function testPluralizedInterval(): void
    {
        $this->assertSame('in 1 month', $this->extension->getPluralizedInterval(1, 1, 'month'));
        $this->assertSame('in 2 months', $this->extension->getPluralizedInterval(2, 1, 'month'));
        $this->assertSame('1 month ago', $this->extension->getPluralizedInterval(1, 0, 'month'));
        $this->assertSame('2 months ago', $this->extension->getPluralizedInterval(2, 0, 'month'));
    }
}
