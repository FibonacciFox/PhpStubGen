<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.SyntaxReceiverCreator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Allows a generator to provide instances of an
 */
class SyntaxReceiverCreator extends \System\MulticastDelegate
{
    /**
     * @return \Microsoft\CodeAnalysis\ISyntaxReceiver
     */
    public function Invoke() {}

    /**
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \Microsoft\CodeAnalysis\ISyntaxReceiver
     */
    public function EndInvoke($result) {}

}
