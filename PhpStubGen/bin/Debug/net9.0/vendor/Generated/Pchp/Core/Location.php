<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Location
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides location in the source code, source file, containing line and column.
 */
class Location extends \System\ValueType
{
    /**
     * @var string
     * Source file path.
     */
    public $Path;

    /**
     * @var int
     * Containing line number.
     */
    public $Line;

    /**
     * @var int
     * Containing solumn number.
     */
    public $Column;

}
