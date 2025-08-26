<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundListEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PHP list expression that can be written to.
 */
class BoundListEx extends \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression implements \Pchp\CodeAnalysis\Semantics\IVariableReference
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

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

}
