<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundOperation
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class BoundOperation implements \Microsoft\CodeAnalysis\IOperation
{
    /**
     * @var string
     */
    public $Language;

    /**
     * @var bool
     */
    public $IsImplicit;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     */
    public $Type;

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Parent() {}

    /**
     * @return \Microsoft\CodeAnalysis\OperationKind
     */
    public function get_Kind() {}

    /**
     * @return \Microsoft\CodeAnalysis\SyntaxNode
     */
    public function get_Syntax() {}

    /**
     * @return \Microsoft\CodeAnalysis\ITypeSymbol
     */
    public function get_Type() {}

    /**
     * @return string
     */
    public function get_Language() {}

    /**
     * @return bool
     */
    public function get_IsImplicit() {}

    /**
     * @return \Microsoft\CodeAnalysis\SemanticModel
     */
    public function get_SemanticModel() {}

}
