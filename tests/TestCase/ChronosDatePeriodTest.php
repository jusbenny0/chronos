<?php
declare(strict_types=1);

/**
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://www.opensource.org/licenses/mit-license.php MIT License
 */

namespace Cake\Chronos\Test\TestCase;

use Cake\Chronos\ChronosDate;
use Cake\Chronos\ChronosDatePeriod;
use DateInterval;
use DatePeriod;
use DateTime;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;

class ChronosDatePeriodTest extends TestCase
{
    public function testChronosPeriod(): void
    {
        $period = new ChronosDatePeriod(new DatePeriod(new DateTime('2025-01-01 00:00:00'), new DateInterval('P1D'), 3));
        $output = [];
        foreach ($period as $key => $value) {
            $output[$key] = $value;
        }
        $this->assertCount(4, $output);
        $this->assertInstanceOf(ChronosDate::class, $output[0]);
        $this->assertSame('2025-01-01 00:00:00', $output[0]->format('Y-m-d H:i:s'));
        $this->assertInstanceOf(ChronosDate::class, $output[1]);
        $this->assertSame('2025-01-02 00:00:00', $output[1]->format('Y-m-d H:i:s'));
        $this->assertInstanceOf(ChronosDate::class, $output[3]);
        $this->assertSame('2025-01-04 00:00:00', $output[3]->format('Y-m-d H:i:s'));
    }

    public function testZeroIntervalThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot create a period with a zero interval');

        $period = new DatePeriod(
            new DateTime('2025-01-01'),
            new DateInterval('PT0S'),
            new DateTime('2025-01-02'),
        );
        new ChronosDatePeriod($period);
    }

    public function testZeroIntervalAllZeroComponents(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $interval = new DateInterval('P0D');
        $period = new DatePeriod(
            new DateTime('2025-01-01'),
            $interval,
            new DateTime('2025-01-02'),
        );
        new ChronosDatePeriod($period);
    }

    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function relativeIntervalProvider(): array
    {
        return [
            'weekday' => ['1 weekday', ['2025-01-03', '2025-01-06', '2025-01-07']],
            'multiple weekdays' => ['2 weekdays', ['2025-01-03', '2025-01-07', '2025-01-09']],
            'next monday' => ['next monday', ['2025-01-03', '2025-01-06', '2025-01-13']],
        ];
    }

    #[DataProvider('relativeIntervalProvider')]
    public function testRelativeInterval(string $interval, array $expected): void
    {
        $period = new ChronosDatePeriod(new DatePeriod(
            new DateTime('2025-01-03'),
            DateInterval::createFromDateString($interval),
            2,
        ));

        $output = [];
        foreach ($period as $value) {
            $output[] = $value->format('Y-m-d');
        }
        $this->assertSame($expected, $output);
    }

    /**
     * `monday` moves to a monday once and never advances after that.
     */
    public function testRelativeIntervalThatStopsAdvancingThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot create a period with a zero interval');

        new ChronosDatePeriod(new DatePeriod(
            new DateTime('2025-01-03'),
            DateInterval::createFromDateString('monday'),
            new DateTime('2025-02-01'),
        ));
    }
}
