<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundArrayItemEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Array item access.
 */
class BoundArrayItemEx extends \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression implements \Pchp\CodeAnalysis\Semantics\IVariableReference, \Microsoft\CodeAnalysis\Operations\IArrayElementReferenceOperation
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Array;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Index;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $array
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $index
     * @return \Pchp\CodeAnalysis\Semantics\BoundArrayItemEx
     */
    public function Update($array, $index) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Pchp\CodeAnalysis\Symbol
     */
    public function get_Symbol() {}

    /**
     * @return \Pchp\CodeAnalysis\Symbols\TypeSymbol
     */
    public function get_Type() {}

    /**
     * @return bool
     */
    public function get_HasAddress() {}

    /**
     * @return \Pchp\CodeAnalysis\CodeGen\IPlace
     */
    public function get_Place() {}

    /**
     * Prepare store operation for given access. Returns information on what was loaded onto the stack (receiver).
     * @param \Pchp\CodeAnalysis\CodeGen\CodeGenerator $cg
     * @param \Pchp\CodeAnalysis\Semantics\BoundAccess $access
     * @return \Pchp\CodeAnalysis\Semantics\LhsStack
     */
    public function EmitStorePreamble($cg, $access) {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_ArrayReference() {}

}
