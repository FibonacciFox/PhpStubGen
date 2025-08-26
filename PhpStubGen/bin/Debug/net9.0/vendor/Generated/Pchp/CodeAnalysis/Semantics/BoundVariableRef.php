<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundVariableRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A variable reference that can be read or written to.
 */
class BoundVariableRef extends \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression implements \Microsoft\CodeAnalysis\Operations\ILocalReferenceOperation
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundVariableName
     * Name of the variable.
     */
    public $Name;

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
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableName $name
     * @return \Pchp\CodeAnalysis\Semantics\BoundVariableRef
     */
    public function Update($name) {}

    /**
     * @return \Microsoft\CodeAnalysis\ILocalSymbol
     */
    public function get_Local() {}

    /**
     * @return bool
     */
    public function get_IsDeclaration() {}

}
