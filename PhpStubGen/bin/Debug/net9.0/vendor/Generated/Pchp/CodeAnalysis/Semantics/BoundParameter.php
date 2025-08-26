<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundParameter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundParameter extends \Pchp\CodeAnalysis\Semantics\BoundVariable implements \Microsoft\CodeAnalysis\Operations\IParameterInitializerOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\IOperation
     */
    public $Value;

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
     * @return \Microsoft\CodeAnalysis\IParameterSymbol
     */
    public function get_Parameter() {}

}
