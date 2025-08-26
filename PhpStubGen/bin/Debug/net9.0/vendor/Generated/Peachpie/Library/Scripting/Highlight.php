<?php
declare(strict_types=1);

namespace Peachpie\Library\Scripting;

/**
 * Stub generated from .NET type Peachpie.Library.Scripting.Highlight
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Highlight
{
    /**
     * Outputs or returns html code for a highlighted version of the given PHP code.
     * @param \Pchp\Core\Context $ctx
     * @param string $source
     * @param bool $return
     * @return \Pchp\Core\PhpValue
     */
    public static function highlight_string($ctx, $source, $return = null) {}

    /**
     * Syntax highlighting of a file.
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @param bool $return
     * @return \Pchp\Core\PhpValue
     */
    public static function highlight_file($ctx, $filename, $return = null) {}

    /**
     * Alias of ().
     * @param \Pchp\Core\Context $ctx
     * @param string $filename
     * @param bool $return
     * @return \Pchp\Core\PhpValue
     */
    public static function show_source($ctx, $filename, $return = null) {}

}
