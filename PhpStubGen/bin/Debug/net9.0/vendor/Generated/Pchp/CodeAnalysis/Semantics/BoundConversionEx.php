<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundConversionEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Explicit conversion operation (cast operation).
 */
class BoundConversionEx extends \Pchp\CodeAnalysis\Semantics\BoundExpression implements \Microsoft\CodeAnalysis\Operations\IConversionOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var bool
     */
    public $RequiresContext;

    /**
     * @var \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public $Conversion;

    /**
     * @var bool
     */
    public $IsChecked;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Operand;

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Operand() {}

    /**
     * @return \Microsoft\CodeAnalysis\IMethodSymbol
     */
    public function get_OperatorMethod() {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public function get_Conversion() {}

    /**
     * @return bool
     */
    public function get_IsTryCast() {}

    /**
     * @return bool
     */
    public function get_IsChecked() {}

}
