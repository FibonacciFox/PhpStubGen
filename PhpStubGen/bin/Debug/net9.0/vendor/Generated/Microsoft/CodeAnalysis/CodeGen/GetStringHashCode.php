<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\CodeGen;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.CodeGen.SwitchStringJumpTableEmitter.GetStringHashCode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Delegate to compute string hash code. This piece is language-specific because VB treats "" and null as equal while C# does not.
 */
class GetStringHashCode extends \System\MulticastDelegate
{
    /**
     * @param string $key
     * @return int
     */
    public function Invoke($key) {}

    /**
     * @param string $key
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($key, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return int
     */
    public function EndInvoke($result) {}

}
