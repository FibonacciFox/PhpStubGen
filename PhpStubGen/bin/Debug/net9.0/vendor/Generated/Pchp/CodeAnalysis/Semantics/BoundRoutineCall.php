<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundRoutineCall
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a function call.
 */
abstract class BoundRoutineCall extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IInvocationOperation
{
    /**
     * @var bool
     */
    public $IsDeeplyCopied;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     * this argument to be supplied to the method.
     */
    public $Instance;

    /**
     * @var bool
     */
    public $IsVirtual;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     * Gets value indicating the arguments has to be unpacked in runtime before passed to the function.
     */
    public $HasArgumentsUnpacking;

    /**
     * @param \Microsoft\CodeAnalysis\IParameterSymbol $parameter
     * @return \Pchp\CodeAnalysis\Semantics\BoundArgument
     */
    public function ArgumentMatchingParameter($parameter) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function get_TargetMethod() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Instance() {}

    /**
     * @return bool
     */
    public function get_IsVirtual() {}

}
