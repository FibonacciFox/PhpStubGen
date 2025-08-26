<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.CatchBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents control flow block of catch item.
 */
class CatchBlock extends \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\IBoundTypeRef
     * Catch variable type.
     */
    public $TypeRef;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundVariableRef
     * A variable where an exception is assigned in. Can be null if catch is non-capturing.
     */
    public $Variable;

}
