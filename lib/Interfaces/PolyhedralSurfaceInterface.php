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

namespace LongitudeOne\SpatialTypes\Interfaces;

/** A connected surface of polygon patches, with an optional open boundary. */
interface PolyhedralSurfaceInterface extends SpatialInterface
{
    /**
     * Return an ordered array of spatial interfaces in the collection.
     *
     * @return PolygonInterface[]
     */
    public function getElements(): array;

    /**
     * Return a patch by index; indexing conventions are defined by the variant.
     *
     * @param int $index Patch index
     */
    public function getPatch(int $index): PolygonInterface;

    /**
     * Return the polygons that compose the polyhedral surface.
     *
     * @return PolygonInterface[]
     */
    public function getPatches(): array;

    /**
     * Return an array of coordinates.
     *
     * @return (float|int|null)[][][][]
     */
    public function toArray(): array;
}
