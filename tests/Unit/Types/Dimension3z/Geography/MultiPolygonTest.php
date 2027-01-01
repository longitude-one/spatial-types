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
use LongitudeOne\SpatialTypes\Types\Dimension3z\Geography\MultiPolygonImmutable;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for the three-dimensional geographic multi-polygon.
 *
 * @internal
 *
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractMultiPolygonImmutable
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractSpatialTypeImmutable
 * @covers \LongitudeOne\SpatialTypes\Types\Dimension3z\Geography\MultiPolygonImmutable
 */
class MultiPolygonTest extends TestCase
{
    private const array DEFAULT_COORDINATE = [[[[1, 2, 3], [3, 4, 5], [3, 6, 42.195], [1, 2, 3]]]];

    /**
     * Test the constructor with geodesic points.
     *
     * @throws SpatialTypeExceptionInterface test shall not throw any exception
     */
    public function testConstructorWithGeodesicPoints(): void
    {
        self::expectException(InvalidValueException::class);
        self::expectExceptionMessageIsOrContains('Out of range longitude value, longitude must be between -180 and 180, got "240W".');
        new MultiPolygonImmutable([[[['240W', '340S', 3], ['45W', '45N', 4], ['45W', '90N', 42.195], ['240W', '340S']]]]);
    }

    /**
     * Test the getDimension method.
     */
    public function testGetDimension(): void
    {
        $multiPolygon = new MultiPolygonImmutable(self::DEFAULT_COORDINATE);
        self::assertTrue($multiPolygon->hasZ());
        self::assertFalse($multiPolygon->hasM());
        $polygon = $multiPolygon->getPolygon(0);
        self::assertTrue($polygon->hasZ());
        self::assertFalse($polygon->hasM());
        foreach ($polygon->getRings() as $ring) {
            self::assertTrue($ring->hasZ());
            self::assertFalse($ring->hasM());
        }
    }

    /**
     * Test the getFamily method.
     */
    public function testGetFamily(): void
    {
        $expected = SpatialModelEnum::GEOGRAPHY;
        $multiPolygon = new MultiPolygonImmutable(self::DEFAULT_COORDINATE);
        self::assertSame($expected, $multiPolygon->getFamily());
        $polygon = $multiPolygon->getPolygon(0);
        self::assertSame($expected, $polygon->getFamily());
        foreach ($polygon->getRings() as $ring) {
            self::assertSame($expected, $ring->getFamily());
        }
    }

    /**
     * Test the getTypes method.
     */
    public function testGetType(): void
    {
        $multiPolygon = new MultiPolygonImmutable(self::DEFAULT_COORDINATE);
        self::assertSame(GeometryTypeEnum::MULTIPOLYGON, $multiPolygon->getType());
    }

    /**
     * Test the json serialize.
     */
    public function testJsonSerialize(): void
    {
        $multiPolygon = new MultiPolygonImmutable(self::DEFAULT_COORDINATE);
        self::assertSame('{"type":"MultiPolygon","coordinates":[[[[1,2,3],[3,4,5],[3,6,42.195],[1,2,3]]]],"srid":0}', json_encode($multiPolygon));
        $multiPolygon = new MultiPolygonImmutable(self::DEFAULT_COORDINATE, 4326);
        self::assertSame('{"type":"MultiPolygon","coordinates":[[[[1,2,3],[3,4,5],[3,6,42.195],[1,2,3]]]],"srid":4326}', json_encode($multiPolygon));
    }
}
