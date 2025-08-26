<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.PhpOperationExtensions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PhpOperationExtensions
{
    /**
     * Returns whether the expression has constant value.
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $expr
     * @return bool
     */
    public static function IsConstant($expr) {}

    /**
     * Gets the  for writing operation.
     * @param \Pchp\CodeAnalysis\Semantics\BoundReferenceExpression $target
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public static function TargetAccess($target) {}

}
