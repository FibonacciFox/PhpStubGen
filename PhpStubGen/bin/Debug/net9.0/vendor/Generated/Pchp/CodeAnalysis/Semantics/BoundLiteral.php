<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundLiteral
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundLiteral extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\ILiteralOperation
{
    /**
     * @var string
     */
    public $Spelling;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $RequiresContext;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @param \System\Object $value
     * @return \Pchp\CodeAnalysis\Semantics\BoundLiteral
     */
    public function Update($value) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
