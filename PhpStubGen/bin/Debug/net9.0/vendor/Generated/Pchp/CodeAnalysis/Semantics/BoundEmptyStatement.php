<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundEmptyStatement
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundEmptyStatement extends \Pchp\CodeAnalysis\Semantics\BoundStatement implements \Microsoft\CodeAnalysis\Operations\IEmptyOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @param \Microsoft\CodeAnalysis\Text\TextSpan $span
     * @return \Pchp\CodeAnalysis\Semantics\BoundEmptyStatement
     */
    public function Update($span) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
