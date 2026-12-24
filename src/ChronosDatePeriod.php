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

namespace Cake\Chronos;

use DateInterval;
use DatePeriod;
use DateTimeImmutable;
use InvalidArgumentException;
use Iterator;

/**
 * DatePeriod wrapper that returns Chronos instances.
 *
 * @template TKey int
 * @template TValue \Cake\Chronos\ChronosDate
 * @template-implements \Iterator<int, \Cake\Chronos\ChronosDate>
 */
class ChronosDatePeriod implements Iterator
{
    /**
     * @var \Iterator<int, \DateTimeInterface>
     */
    protected Iterator $iterator;

    /**
     * @param \DatePeriod $period The DatePeriod to wrap.
     * @throws \InvalidArgumentException If the period has a zero interval which would cause an infinite loop.
     */
    public function __construct(DatePeriod $period)
    {
        if (static::isZeroInterval($period->getDateInterval())) {
            throw new InvalidArgumentException(
                'Cannot create a period with a zero interval. This would cause an infinite loop when iterating.',
            );
        }

        /** @var \Iterator<int, \DateTimeInterface> $iterator */
        $iterator = $period->getIterator();
        $this->iterator = $iterator;
    }

    /**
     * Check if a DateInterval is effectively zero.
     *
     * Relative intervals such as `1 weekday` or `next monday` have no value in any
     * of the unit properties, so they are applied to a date to see if they advance it.
     *
     * @param \DateInterval $interval The interval to check.
     * @return bool True if the interval is zero.
     */
    protected static function isZeroInterval(DateInterval $interval): bool
    {
        $hasUnits = $interval->y !== 0
            || $interval->m !== 0
            || $interval->d !== 0
            || $interval->h !== 0
            || $interval->i !== 0
            || $interval->s !== 0
            || (int)($interval->f * 1_000_000) !== 0;
        if ($hasUnits) {
            return false;
        }

        // Compare the second step, as `monday` moves to a monday once and then stays there.
        $date = (new DateTimeImmutable('2025-01-01 00:00:00 UTC'))->add($interval);

        return $date == $date->add($interval);
    }

    /**
     * @return \Cake\Chronos\ChronosDate
     */
    public function current(): ChronosDate
    {
        return new ChronosDate($this->iterator->current());
    }

    /**
     * @return int
     */
    public function key(): int
    {
        return $this->iterator->key();
    }

    /**
     * @return void
     */
    public function next(): void
    {
        $this->iterator->next();
    }

    /**
     * @return void
     */
    public function rewind(): void
    {
        $this->iterator->rewind();
    }

    /**
     * @return bool
     */
    public function valid(): bool
    {
        return $this->iterator->valid();
    }
}
