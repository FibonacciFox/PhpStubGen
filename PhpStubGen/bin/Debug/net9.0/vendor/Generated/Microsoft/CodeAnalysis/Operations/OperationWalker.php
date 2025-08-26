<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis\Operations;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.Operations.OperationWalker
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  that descends an entire  tree visiting each IOperation and its child IOperation nodes in depth-first order.
 */
abstract class OperationWalker extends \Microsoft\CodeAnalysis\Operations\OperationVisitor
{
    /**
     * @param \Microsoft\CodeAnalysis\IOperation $operation
     * @return void
     */
    public function Visit($operation) {}

    /**
     * @param \Microsoft\CodeAnalysis\IOperation $operation
     * @return void
     */
    public function DefaultVisit($operation) {}

}
