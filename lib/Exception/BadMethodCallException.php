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

namespace LongitudeOne\SpatialTypes\Exception;

use LongitudeOne\SpatialCore\Diagnostic\DiagnosticValueFormatter;
use LongitudeOne\SpatialCore\Enum\CoordinateDimensionEnum;

/**
 * This exception is thrown when a method should not be called in a class.
 *
 * As example, if a developer constructs a PointM object, the method "hasZ" should not be called.
 * If the method "hasZ" is still called, this exception is thrown.
 */
class BadMethodCallException extends \BadMethodCallException implements SpatialTypeExceptionInterface
{
    /**
     * Create a new instance of the exception when a method should not be called in a class.
     *
     * @param string                  $method    the method name
     * @param CoordinateDimensionEnum $dimension the dimension
     */
    public static function create(string $method, CoordinateDimensionEnum $dimension): self
    {
        return new self(\sprintf('The method "%s" cannot be called with a spatial object with dimensions "%s".', DiagnosticValueFormatter::format($method), $dimension->value));
    }
}
