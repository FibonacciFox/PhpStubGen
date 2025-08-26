<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundGlobalVariableStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundGlobalVariableStatement extends \Pchp\CodeAnalysis\Semantics\BoundStatement implements \Microsoft\CodeAnalysis\Operations\IVariableDeclarationOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundVariableRef
     * The variable that will be referenced to a global variable.
     */
    public $Variable;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundVariableRef $variable
     * @return \Pchp\CodeAnalysis\Semantics\BoundGlobalVariableStatement
     */
    public function Update($variable) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\IVariableInitializerOperation
     */
    public function get_Initializer() {}

}
