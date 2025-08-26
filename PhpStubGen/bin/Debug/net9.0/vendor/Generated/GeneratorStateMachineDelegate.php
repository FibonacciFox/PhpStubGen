<?php
declare(strict_types=1);

/**
 * Stub generated from .NET type GeneratorStateMachineDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GeneratorStateMachineDelegate extends \System\MulticastDelegate
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $this
     * @param \Pchp\Core\PhpArray $locals
     * @param \Pchp\Core\PhpArray $tmpLocals
     * @param \Generator $gen
     * @return void
     */
    public function Invoke($ctx, $this, $locals, $tmpLocals, $gen) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \System\Object $this
     * @param \Pchp\Core\PhpArray $locals
     * @param \Pchp\Core\PhpArray $tmpLocals
     * @param \Generator $gen
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($ctx, $this, $locals, $tmpLocals, $gen, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return void
     */
    public function EndInvoke($result) {}

}
