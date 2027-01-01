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

namespace LongitudeOne\SpatialTypes\Tests\Unit\Types\Dimension2\Geography;

use LongitudeOne\SpatialCore\Enum\GeometryTypeEnum;
use LongitudeOne\SpatialTypes\Types\Dimension2\Geography\GeographyCollectionImmutable;
use LongitudeOne\SpatialTypes\Types\Dimension2\Geography\PointImmutable;
use LongitudeOne\SpatialTypes\Types\Dimension2\Geography\PolygonImmutable as GeographicPolygon;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \LongitudeOne\SpatialTypes\Internal\Types\AbstractCollectionImmutable
 * @covers \LongitudeOne\SpatialTypes\Types\Dimension2\Geography\GeographyCollectionImmutable
 */
class GeographyCollectionTest extends TestCase
{
    /**
     * Test that construction accepts another GeographyCollection.
     *
     * @see https://github.com/longitude-one/spatial-types/issues/1
     */
    public function testAddElementWithGeographyCollection(): void
    {
        $nestedCollection = new GeographyCollectionImmutable();
        $geographyCollection = new GeographyCollectionImmutable(0, [$nestedCollection]);

        self::assertSame([$nestedCollection], $geographyCollection->getElements());
    }

    /**
     * Test the get Elements method.
     */
    public function testGetElements(): void
    {
        $polygon = new GeographicPolygon([]);
        $geographyCollection = new GeographyCollectionImmutable(0, [$polygon]);
        self::assertSame([$polygon], $geographyCollection->getElements());
    }

    /**
     * Test the type getter.
     */
    public function testGetType(): void
    {
        self::assertSame(GeometryTypeEnum::GEOMETRYCOLLECTION, new GeographyCollectionImmutable()->getType());
    }

    /**
     * Test the hasElement method.
     */
    public function testHasElement(): void
    {
        $polygon = new GeographicPolygon([]);
        $geographyCollection = new GeographyCollectionImmutable(0, [$polygon]);
        self::assertTrue($geographyCollection->hasElement($polygon));
    }

    /**
     * Test the toArray method.
     */
    public function testToArray(): void
    {
        $polygon = new GeographicPolygon([], 4326);
        self::assertSame([], new GeographyCollectionImmutable()->toArray());
        $geographyCollection = new GeographyCollectionImmutable(4326, [$polygon, new PointImmutable(1, 2, 4326)]);
        self::assertSame([[], [1, 2]], $geographyCollection->toArray());
    }
}
