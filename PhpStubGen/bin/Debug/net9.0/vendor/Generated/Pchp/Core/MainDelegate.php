<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.MainDelegate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Signature of the scripts main method.
 */
class MainDelegate extends \System\MulticastDelegate
{
    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $locals
     * @param \System\Object $this
     * @param \System\RuntimeTypeHandle $self
     * @return \Pchp\Core\PhpValue
     */
    public function Invoke($ctx, $locals, $this, $self) {}

    /**
     * @param \Pchp\Core\Context $ctx
     * @param \Pchp\Core\PhpArray $locals
     * @param \System\Object $this
     * @param \System\RuntimeTypeHandle $self
     * @param \System\AsyncCallback $callback
     * @param \System\Object $object
     * @return \System\IAsyncResult
     */
    public function BeginInvoke($ctx, $locals, $this, $self, $callback, $object) {}

    /**
     * @param \System\IAsyncResult $result
     * @return \Pchp\Core\PhpValue
     */
    public function EndInvoke($result) {}

}
