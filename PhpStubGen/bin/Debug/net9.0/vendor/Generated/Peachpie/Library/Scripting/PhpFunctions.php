<?php
declare(strict_types=1);

namespace Peachpie\Library\Scripting;

/**
 * Stub generated from .NET type Peachpie.Library.Scripting.PhpFunctions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpFunctions
{
    /**
     * Creates an anonymous function from the parameters passed, and returns a unique name for it.
     * @param \Pchp\Core\Context $ctx Runtime context.
     * @param string $args The function arguments.
     * @param string $code the function body.
     * @return string Returns a unique function name as a string, or FALSE on error.
     */
    public static function create_function($ctx, $args, $code) {}

}
