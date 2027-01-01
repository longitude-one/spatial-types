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

namespace LongitudeOne\SpatialTypes\Tests\Unit\Types\Dimension2\Geometry;

use LongitudeOne\SpatialCore\Enum\GeometryTypeEnum;
use LongitudeOne\SpatialTypes\Types\Dimension2\Geometry\GeometryCollectionImmutable;
use LongitudeOne\SpatialTypes\Types\Dimension2\Geometry\PointImmutable;
use LongitudeOne\SpatialTypes\Types\Dimension2\Geometry\PolygonImmutable as GeometricPolygon;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractCollectionImmutable
 * @covers \LongitudeOne\SpatialTypes\Types\Dimension2\Geometry\GeometryCollectionImmutable
 */
class GeometryCollectionTest extends TestCase
{
    /**
     * Test that construction accepts another GeometryCollection.
     *
     * @see https://github.com/longitude-one/spatial-types/issues/1
     */
    public function testAddElementWithGeometryCollection(): void
    {
        $nestedCollection = new GeometryCollectionImmutable();
        $geometryCollection = new GeometryCollectionImmutable(0, [$nestedCollection]);

        self::assertSame([$nestedCollection], $geometryCollection->getElements());
    }

    /**
     * Test the get Elements method.
     */
    public function testGetElements(): void
    {
        $polygon = new GeometricPolygon([]);
        $geometryCollection = new GeometryCollectionImmutable(0, [$polygon]);
        self::assertSame([$polygon], $geometryCollection->getElements());
    }

    /**
     * Test the type getter.
     */
    public function testGetType(): void
    {
        self::assertSame(GeometryTypeEnum::GEOMETRYCOLLECTION, new GeometryCollectionImmutable()->getType());
    }

    /**
     * Test the hasElement method.
     */
    public function testHasElement(): void
    {
        $polygon = new GeometricPolygon([]);
        $geometryCollection = new GeometryCollectionImmutable(0, [$polygon]);
        self::assertTrue($geometryCollection->hasElement($polygon));
    }

    /**
     * Test the toArray method.
     */
    public function testToArray(): void
    {
        $polygon = new GeometricPolygon([], 4326);
        self::assertSame([], new GeometryCollectionImmutable()->toArray());
        $geometryCollection = new GeometryCollectionImmutable(4326, [$polygon, new PointImmutable(1, 2, 4326)]);
        self::assertSame([[], [1, 2]], $geometryCollection->toArray());
    }
}
