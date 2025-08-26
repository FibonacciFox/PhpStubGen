<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.IScript
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Encapsulates a compiled script that can be evaluated.
 */
interface IScript
{
    /**
     * Evaluates the script.
     * @param \Pchp\Core\Context $ctx Current runtime context.
     * @param \Pchp\Core\PhpArray $locals Array of local variables.
     * @param \System\Object $this Optional. Reference to current $this object.
     * @param \System\RuntimeTypeHandle $self Optional. Current type context in which the script is included. Used to resolve self and parent in evaluated script.
     * @return \Pchp\Core\PhpValue Return value of the script.
     */
    public function Evaluate($ctx, $locals, $this = null, $self = null);

}
