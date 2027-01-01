<?php

/*
 * This file is part of the LongitudeOne Spatial project.
 *
 * Copyright (c) 2026-2027 Alexandre Tranchant <alexandre.tranchant@gmail.com>
 *
 * See LICENSE for copyright and license information.
 *
 */

declare(strict_types=1);

namespace LongitudeOne\SpatialTypes\Tests\Issue\Issue2;

use LongitudeOne\SpatialTypes\Types\Dimension2\Geography\PointImmutable;
use PHPUnit\Framework\TestCase;

/**
 * Regression tests for issue #2: negative geodesic coordinates.
 *
 * @internal
 *
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractPointImmutable
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractSpatialTypeImmutable
 * @covers \LongitudeOne\SpatialTypes\Types\Dimension2\Geography\PointImmutable
 */
class PointTest extends TestCase
{
    /**
     * Regression test for issue #2: accept a negative south latitude.
     */
    public function testConstructsNegativeSouthLatitude(): void
    {
        self::assertSame(-40, new PointImmutable(0, '-40S')->getLatitude());
    }

    /**
     * Regression test for issue #2: accept a negative west longitude.
     */
    public function testConstructsNegativeWestLongitude(): void
    {
        self::assertSame(-40, new PointImmutable('-40W', 0)->getLongitude());
    }
}
