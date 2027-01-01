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

use LongitudeOne\SpatialTypes\Value\Coordinates;

/** Immutable polygon read and copy contract. */
interface ImmutablePolygonInterface extends ImmutableSpatialInterface, PolygonInterface
{
    /** @return ImmutableLineStringInterface[] */
    public function getElements(): array;

    /**
     * Return a ring from the polygon.
     *
     * @param int $index Index of the ring
     */
    public function getRing(int $index): ImmutableLineStringInterface;

    /**
     * Return the rings that compose the polygon.
     *
     * @return ImmutableLineStringInterface[]
     */
    public function getRings(): array;

    /**
     * Return an array of coordinates.
     *
     * @return (float|int|null)[][][]
     */
    public function toArray(): array;

    /**
     * Return a new polygon with replacement ring coordinates.
     *
     * The returned polygon preserves this instance's family, dimension, and
     * Spatial Reference Identifier (SRID). Every coordinate tuple must match
     * this instance's coordinate layout; ring closure is not checked.
     *
     * @param array<array<array{0: float|int|string|null, 1: float|int|string|null, 2 ?: float|int|null, 3 ?: float|int|null}>> $coordinates replacement ring coordinates
     */
    public function withArrayOfCoordinates(array $coordinates): static;

    /**
     * Return a new polygon with one replacement point in a ring.
     *
     * The returned polygon preserves this instance's family, dimension, and
     * Spatial Reference Identifier (SRID). A replacement of the first or last
     * point of a ring is applied to both endpoints to preserve ring closure.
     *
     * @param int         $ringIndex   index of the ring to replace; negative indexes count from the end
     * @param int         $pointIndex  index of the point to replace; negative indexes count from the end
     * @param Coordinates $coordinates replacement point coordinates
     */
    public function withPoint(int $ringIndex, int $pointIndex, Coordinates $coordinates): static;

    /**
     * Return a new polygon with one replacement ring.
     *
     * The returned polygon preserves this instance's family, dimension, and
     * Spatial Reference Identifier (SRID). The replacement coordinates must
     * use this polygon's coordinate layout; ring closure is not checked.
     *
     * @param int                                                                                                        $ringIndex   index of the ring to replace; negative indexes count from the end
     * @param array<array{0: float|int|string|null, 1: float|int|string|null, 2 ?: float|int|null, 3 ?: float|int|null}> $coordinates replacement ring coordinates
     */
    public function withRing(int $ringIndex, array $coordinates): static;
}
