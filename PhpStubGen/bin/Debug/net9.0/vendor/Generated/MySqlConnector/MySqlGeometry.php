<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlGeometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents MySQL's internal GEOMETRY format: https://dev.mysql.com/doc/refman/8.0/en/gis-data-formats.html#gis-internal-format
 */
class MySqlGeometry
{
    /**
     * @var int
     * The Spatial Reference System ID of this geometry.
     */
    public $SRID;

    /**
     * @var array
     * The internal MySQL form of this geometry.
     */
    public $Value;

}
