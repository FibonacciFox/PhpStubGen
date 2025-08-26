<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.Edge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an edge to other blocks.
 */
abstract class Edge extends \Devsense\PHP\Syntax\Ast\AstNode implements \Pchp\CodeAnalysis\CodeGen\IGenerator
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * The block after the edge. Can be a null reference.
     */
    public $NextBlock;

    /**
     * @var bool
     * Gets value indicating whether the edge represents a conditional edge.
     */
    public $IsConditional;

    /**
     * @var bool
     * Gets value indicating whether the edge represents try/catch.
     */
    public $IsTryCatch;

    /**
     * @var bool
     * Gets value indicating whether the edge represents switch.
     */
    public $IsSwitch;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * Condition expression of conditional edge.
     */
    public $Condition;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock
     * Finally block of try/catch edge.
     */
    public $FinallyBlock;

    /**
     * Emits IL into the underlaying .
     * @param \Pchp\CodeAnalysis\CodeGen\CodeGenerator $cg
     * @return void
     */
    public function Generate($cg) {}

}
