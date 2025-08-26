<?php
declare(strict_types=1);

namespace Microsoft\CodeAnalysis;

/**
 * Stub generated from .NET type Microsoft.CodeAnalysis.NullabilityInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NullabilityInfo extends \System\ValueType
{
    /**
     * @var \Microsoft\CodeAnalysis\NullableAnnotation
     * The nullable annotation of the expression represented by the syntax node. This represents the nullability of expressions that can be assigned to this expression, if this expression can be used as an lvalue.
     */
    public $Annotation;

    /**
     * @var \Microsoft\CodeAnalysis\NullableFlowState
     * The nullable flow state of the expression represented by the syntax node. This represents the compiler's understanding of whether this expression can currently contain null, if this expression can be used as an rvalue.
     */
    public $FlowState;

    /**
     * @method bool Equals(\Microsoft\CodeAnalysis\NullabilityInfo $other)
     */
    /**
     * @param \System\Object $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
