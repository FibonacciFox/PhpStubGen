<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.SwitchEdge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents switch edge.
 */
class SwitchEdge extends \Pchp\CodeAnalysis\Semantics\Graph\Edge
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     */
    public $NextBlock;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * The expression representing the switch value.
     */
    public $SwitchValue;

    /**
     * @var bool
     */
    public $IsSwitch;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\CaseBlock
     * Gets the case blocks representing a default section.
     */
    public $DefaultBlock;

}
