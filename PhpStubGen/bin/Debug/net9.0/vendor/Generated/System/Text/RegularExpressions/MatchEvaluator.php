<?php
declare(strict_types=1);

namespace System\Text\RegularExpressions;

/**
 * Stub generated from .NET type System.Text.RegularExpressions.MatchEvaluator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MatchEvaluator extends \System\MulticastDelegate
{
    /**
     * @param \System\Text\RegularExpressions\Match $match
     * @return string
     */
    public function Invoke($match) {}

    /**
     * @param \System\Text\RegularExpressions\Match $match
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($match, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return string
     */
    public function EndInvoke($result) {}

}
