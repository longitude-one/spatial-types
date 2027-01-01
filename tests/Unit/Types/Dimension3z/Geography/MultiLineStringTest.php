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

namespace LongitudeOne\SpatialTypes\Tests\Unit\Types\Dimension3z\Geography;

use LongitudeOne\SpatialCore\Enum\GeometryTypeEnum;
use LongitudeOne\SpatialCore\Enum\SpatialModelEnum;
use LongitudeOne\SpatialTypes\Exception\InvalidValueException;
use LongitudeOne\SpatialTypes\Exception\SpatialTypeExceptionInterface;
use LongitudeOne\SpatialTypes\Types\Dimension3z\Geography\MultiLineStringImmutable;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the three-dimensional geographic multi-line string.
 *
 * @internal
 *
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractMultiLineStringImmutable
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractSpatialTypeImmutable
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\Collection\AbstractLineStringCollectionImmutable
 * @covers \LongitudeOne\SpatialTypes\Types\Dimension3z\Geography\MultiLineStringImmutable
 */
class MultiLineStringTest extends TestCase
{
    /**
     * Test the constructor with geodesic points.
     *
     * @throws SpatialTypeExceptionInterface test shall not throw any exception
     */
    public function testConstructorWithGeodesicPoints(): void
    {
        self::expectException(InvalidValueException::class);
        self::expectExceptionMessageIsOrContains('Out of range longitude value, longitude must be between -180 and 180, got "240W".');
        new MultiLineStringImmutable([[['240W', '340S', 0], ['45W', '45N', -1], ['45W', '90N', 42.195]]]);
    }

    /**
     * Test the getDimension method.
     */
    public function testGetDimension(): void
    {
        $multiLineString = new MultiLineStringImmutable([[[1, 2, -3], [3, 4, 5], [3, 6, 42.195], [1, 2, -3]]]);
        self::assertTrue($multiLineString->hasZ());
        self::assertFalse($multiLineString->hasM());
        $ring = $multiLineString->getLineString(0);
        self::assertTrue($ring->hasZ());
        self::assertFalse($ring->hasM());
        foreach ($ring->getPoints() as $point) {
            self::assertTrue($point->hasZ());
            self::assertFalse($point->hasM());
        }
    }

    /**
     * Test the getFamily method.
     */
    public function testGetFamily(): void
    {
        $expected = SpatialModelEnum::GEOGRAPHY;
        $multiLineString = new MultiLineStringImmutable([[[1, 2, -3], [3, 4, 5], [3, 6, 42.195], [1, 2, -3]]]);
        self::assertSame($expected, $multiLineString->getFamily());
        $ring = $multiLineString->getLineString(0);
        self::assertSame($expected, $ring->getFamily());
        foreach ($ring->getPoints() as $point) {
            self::assertSame($expected, $point->getFamily());
        }
    }

    /**
     * Test the getTypes method.
     */
    public function testGetType(): void
    {
        $multiLineString = new MultiLineStringImmutable([[[1, 2, -3], [3, 4, 5], [3, 6, 42.195], [1, 2, -3]]]);
        self::assertSame(GeometryTypeEnum::MULTILINESTRING, $multiLineString->getType());
    }

    /**
     * Test the json serialize.
     */
    public function testJsonSerialize(): void
    {
        $multiLineString = new MultiLineStringImmutable([[[1, 2, -3], [3, 4, 5], [3, 6, 42.195], [1, 2, -3]]]);
        self::assertSame('{"type":"MultiLineString","coordinates":[[[1,2,-3],[3,4,5],[3,6,42.195],[1,2,-3]]],"srid":0}', json_encode($multiLineString));
        $multiLineString = new MultiLineStringImmutable([[[1, 2, -3], [3, 4, 5], [3, 6, 42.195], [1, 2, -3]]], 4326);
        self::assertSame('{"type":"MultiLineString","coordinates":[[[1,2,-3],[3,4,5],[3,6,42.195],[1,2,-3]]],"srid":4326}', json_encode($multiLineString));
    }
}
