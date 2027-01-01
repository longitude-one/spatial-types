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

namespace LongitudeOne\SpatialTypes\Types\Dimension4zm\Geography;

use LongitudeOne\SpatialCore\Enum\CoordinateDimensionEnum;
use LongitudeOne\SpatialCore\Enum\GeometryTypeEnum;
use LongitudeOne\SpatialCore\Enum\SpatialModelEnum;
use LongitudeOne\SpatialTypes\Interfaces\ImmutablePolyhedralSurfaceInterface;
use LongitudeOne\SpatialTypes\Internal\Types\AbstractPolyhedralSurfaceImmutable;

final class PolyhedralSurfaceImmutable extends AbstractPolyhedralSurfaceImmutable implements ImmutablePolyhedralSurfaceInterface
{
    /**
     * Return the four-dimensional XYZM coordinate layout.
     */
    public function getDimension(): CoordinateDimensionEnum
    {
        return CoordinateDimensionEnum::XYZM;
    }

    /**
     * Return the geography family.
     */
    public function getFamily(): SpatialModelEnum
    {
        return SpatialModelEnum::GEOGRAPHY;
    }

    /**
     * Return the multipolygon type.
     */
    public function getType(): GeometryTypeEnum
    {
        return GeometryTypeEnum::POLYHEDRALSURFACE;
    }
}
