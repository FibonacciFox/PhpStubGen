<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.ControlFlowBranch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a control flow branch from a  basic block to a basic block in a .
 */
class ControlFlowBranch
{
    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\BasicBlock
     * Source basic block of this branch.
     */
    public $Source;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\BasicBlock
     * Destination basic block of this branch.
     */
    public $Destination;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowBranchSemantics
     * Semantics associated with this branch (such as "regular", "return", "throw", etc).
     */
    public $Semantics;

    /**
     * @var bool
     * Indicates if this branch represents  of the  basic block.
     */
    public $IsConditionalSuccessor;

}
