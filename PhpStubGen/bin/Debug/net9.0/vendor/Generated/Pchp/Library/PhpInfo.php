<?php
declare(strict_types=1);

namespace Pchp\Library;

/**
 * Stub generated from .NET type Pchp.Library.PhpInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Phpinfo library
 */
abstract class PhpInfo
{
    /**
     * Outputs information about PHP's configuration
     * @param \Pchp\Core\Context $ctx The php context.
     * @param \Pchp\Library\PhpInfo\PhpInfoWhat $what The output may be customized by passing one or more of the following constants bitwise values summed together in the optional  parameter. One can also combine the respective constants or bitwise values together with the or operator.
     * @return bool
     */
    public static function phpinfo($ctx, $what = null) {}

}
