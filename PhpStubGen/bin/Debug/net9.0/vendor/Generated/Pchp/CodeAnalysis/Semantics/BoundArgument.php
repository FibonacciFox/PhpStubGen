<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundArgument
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundArgument extends \Pchp\CodeAnalysis\Semantics\BoundOperation implements \Microsoft\CodeAnalysis\Operations\IArgumentOperation, \Pchp\CodeAnalysis\Semantics\IPhpArgumentOperation
{
    /**
     * @var \Microsoft\CodeAnalysis\Operations\ArgumentKind
     */
    public $ArgumentKind;

    /**
     * @var \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public $InConversion;

    /**
     * @var bool
     */
    public $IsUnpacking;

    /**
     * @var string
     */
    public $ParameterName;

    /**
     * @var \Microsoft\CodeAnalysis\OperationKind
     */
    public $Kind;

    /**
     * @var \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public $OutConversion;

    /**
     * @var \Microsoft\CodeAnalysis\IParameterSymbol
     */
    public $Parameter;

    /**
     * @var \Microsoft\CodeAnalysis\SyntaxNode
     */
    public $Syntax;

    /**
     * @var \Devsense\PHP\Syntax\Ast\LangElement
     */
    public $PhpSyntax;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Value;

    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     */
    public $Type;

    /**
     * Creates the argument.
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $value
     * @param string $name
     * @return \Pchp\CodeAnalysis\Semantics\BoundArgument
     */
    public static function Create($value, $name = null) {}

    /**
     * Creates the argument that will be unpacked. The argument is an array which elements will be passed as actual arguments.
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $value
     * @param string $name
     * @return \Pchp\CodeAnalysis\Semantics\BoundArgument
     */
    public static function CreateUnpacking($value, $name = null) {}

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $value
     * @param \Microsoft\CodeAnalysis\Operations\ArgumentKind $kind
     * @return \Pchp\CodeAnalysis\Semantics\BoundArgument
     */
    public function Update($value, $kind) {}

    /**
     * @param \Microsoft\CodeAnalysis\Operations\OperationVisitor $visitor
     * @return void
     */
    public function Accept($visitor) {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\ArgumentKind
     */
    public function get_ArgumentKind() {}

    /**
     * @return \Microsoft\CodeAnalysis\IParameterSymbol
     */
    public function get_Parameter() {}

    /**
     * @return \Microsoft\CodeAnalysis\IOperation
     */
    public function get_Value() {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public function get_InConversion() {}

    /**
     * @return \Microsoft\CodeAnalysis\Operations\CommonConversion
     */
    public function get_OutConversion() {}

    /**
     * @return bool
     */
    public function get_IsUnpacking() {}

    /**
     * @return string
     */
    public function get_ParameterName() {}

}
