<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.ControlFlowGraph
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents statements control flow graph.
 */
class ControlFlowGraph extends \Devsense\PHP\Syntax\Ast\AstNode
{
    /**
     * @var bool
     */
    public $HasFlowState;

    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\FlowContext
     * Gets flow analysis context for this CFG.
     */
    public $FlowContext;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Gets the control flow start block. Cannot be null.
     */
    public $Start;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Gets the control flow exit block. Cannot be null.
     */
    public $Exit;

    /**
     * Gets possible types of a local variable.
     * @param string $varname
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function GetLocalTypeMask($varname) {}

    /**
     * Gets new (unique) color for use by graph algorithms.
     * @return int New color index.
     */
    public function NewColor() {}

}
