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

use LongitudeOne\SpatialCore\Enum\SpatialModelEnum;
use LongitudeOne\SpatialTypes\Reference\SpatialReference;

/** Mutable spatial contract; type-specific editing is introduced separately. */
interface MutableSpatialInterface extends SpatialInterface
{
    /** Change the declared family without transforming coordinates.
     * @param SpatialModelEnum $family Declared spatial family
     */
    public function setFamily(SpatialModelEnum $family): static;

    /** Change the declared reference without transforming coordinates.
     * @param SpatialReference $reference Declared reference
     */
    public function setSpatialReference(SpatialReference $reference): static;

    /** Change the declared SRID without transforming coordinates.
     * @param int $srid Declared reference identifier
     */
    public function setSrid(int $srid): static;
}
