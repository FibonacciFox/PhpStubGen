<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundTryGetItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Shortcut for isset($Array[$Index]) ? $Array[$Index] : Fallback.
 */
class BoundTryGetItem extends \Pchp\CodeAnalysis\Semantics\BoundExpression
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Array;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Index;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Fallback;

    /**
     * @var bool
     */
    public $RequiresContext;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $array
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $index
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $fallback
     * @return \Pchp\CodeAnalysis\Semantics\BoundTryGetItem
     */
    public function Update($array, $index, $fallback) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

}
