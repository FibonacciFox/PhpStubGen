<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundArrayEx.BoundArrayInitializer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundArrayInitializer extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IArrayInitializerOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundArrayEx $array
     * @return \Pchp\CodeAnalysis\Semantics\BoundArrayEx\BoundArrayInitializer
     */
    public function Update($array) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
