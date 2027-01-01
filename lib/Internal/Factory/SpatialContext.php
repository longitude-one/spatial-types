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

namespace LongitudeOne\SpatialTypes\Internal\Factory;

use LongitudeOne\SpatialCore\Enum\CoordinateDimensionEnum;
use LongitudeOne\SpatialCore\Enum\SpatialModelEnum;
use LongitudeOne\SpatialTypes\Reference\SpatialReference;

/**
 * Immutable context used to create a spatial type.
 *
 * @internal this context supports the internal factory pipeline
 */
final readonly class SpatialContext
{
    /** Spatial reference propagated to every value created by this context. */
    public SpatialReference $reference;

    /** Legacy SRID view retained for source compatibility with factory clients. */
    public int $srid;

    /**
     * @param int|SpatialReference    $srid      Spatial reference or legacy SRID
     * @param SpatialModelEnum        $family    Spatial family
     * @param CoordinateDimensionEnum $dimension Coordinate dimension
     */
    public function __construct(
        int|SpatialReference $srid = 0,
        public SpatialModelEnum $family = SpatialModelEnum::GEOMETRY,
        public CoordinateDimensionEnum $dimension = CoordinateDimensionEnum::XY,
    ) {
        $this->reference = $srid instanceof SpatialReference ? $srid : SpatialReference::fromSrid($srid);
        $this->srid = $this->reference->srid();
    }
}
