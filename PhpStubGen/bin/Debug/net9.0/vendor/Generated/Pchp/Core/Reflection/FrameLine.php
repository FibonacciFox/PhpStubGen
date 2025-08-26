<?php
declare(strict_types=1);

namespace Pchp\Core\Reflection;

/**
 * Stub generated from .NET type Pchp.Core.Reflection.PhpStackTrace.FrameLine
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper class representing a single PHP stack frame information.
 */
class FrameLine
{
    /**
     * @var bool
     */
    public $HasLocation;

    /**
     * @return \Pchp\Core\PhpArray
     */
    public function ToUserFrame() {}

    /**
     * @param int $order
     * @param \System\Text\StringBuilder $result
     * @return void
     */
    public function GetStackTraceLine($order, $result) {}

    /**
     * @return string
     */
    public function ToString() {}

}
