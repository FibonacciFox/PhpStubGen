<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\FlowAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.FlowAnalysis.BasicBlock
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a basic block in a  with a sequence of . Once a basic block is entered, all operations in it are always executed. Optional , if non-null, is evaluated after the . Control flow leaves the basic block by taking either the  branch or the  branch.
 */
class BasicBlock
{
    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\BasicBlockKind
     * Basic block kind (entry, block, or exit).
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\IOperation
     * Optional branch value, which if non-null, is evaluated after . For conditional branches, this value is used to represent the condition which determines if is taken or not. For non-conditional branches, this value is used to represent the return or throw value associated with the .
     */
    public $BranchValue;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowConditionKind
     * Indicates the condition kind for the branch out of the basic block.
     */
    public $ConditionKind;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowBranch
     * Optional fall through branch executed at the end of the basic block. This branch is null for exit block, and non-null for all other basic blocks.
     */
    public $FallThroughSuccessor;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowBranch
     * Optional conditional branch out of the basic block. If non-null, this branch may be taken at the end of the basic block based on the  and .
     */
    public $ConditionalSuccessor;

    /**
     * @var int
     * Unique ordinal for each basic block in a , which can be used to index into  array.
     */
    public $Ordinal;

    /**
     * @var bool
     * Indicates if control flow can reach this basic block from the entry block of the graph.
     */
    public $IsReachable;

    /**
     * @var \Microsoft\CodeAnalysis\FlowAnalysis\ControlFlowRegion
     * Enclosing region.
     */
    public $EnclosingRegion;

}
