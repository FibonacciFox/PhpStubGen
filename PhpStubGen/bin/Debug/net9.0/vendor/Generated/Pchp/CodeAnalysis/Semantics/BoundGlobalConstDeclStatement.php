<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundGlobalConstDeclStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundGlobalConstDeclStatement extends \Pchp\CodeAnalysis\Semantics\BoundStatement
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     */
    public $Name;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Value;

    /**
     * @param \Devsense\PHP\Syntax\QualifiedName $name
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $value
     * @return \Pchp\CodeAnalysis\Semantics\BoundGlobalConstDeclStatement
     */
    public function Update($name, $value) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
