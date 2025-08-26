<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics\Graph;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.Graph.ForeachEnumereeEdge
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents foreach edge through the enumeree invocation.
 */
class ForeachEnumereeEdge extends \Pchp\CodeAnalysis\Semantics\Graph\SimpleEdge
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * Array to enumerate through.
     */
    public $Enumeree;

    /**
     * @var bool
     */
    public $AreValuesAliased;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\Graph\BoundBlock $target
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $enumeree
     * @param bool $aliasedValues
     * @return \Pchp\CodeAnalysis\Semantics\Graph\ForeachEnumereeEdge
     */
    public function Update($target, $enumeree, $aliasedValues) {}

}
