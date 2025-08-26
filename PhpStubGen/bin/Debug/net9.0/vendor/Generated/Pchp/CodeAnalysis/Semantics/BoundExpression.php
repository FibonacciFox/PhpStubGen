<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundExpression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class BoundExpression extends \Pchp\CodeAnalysis\Semantics\BoundOperation implements \Pchp\CodeAnalysis\Semantics\IPhpExpression
{
    /**
     * @var \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     * The type analysis result. Gets possible combination of the value type after evaluation.
     */
    public $TypeRefMask;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundAccess
     * Additional expression access, specifies how the expression is being accessed.
     */
    public $Access;

    /**
     * @var \Microsoft\CodeAnalysis\Operations\CommonConversion
     * Lazily resolved conversion used to access the value. Emitted and the result always implicitly converted to .
     */
    public $BoundConversion;

    /**
     * @var \Devsense\PHP\Syntax\Ast\LangElement
     */
    public $PhpSyntax;

    /**
     * @var \Microsoft\CodeAnalysis\ITypeSymbol
     * Lazily resolved type of the expression result.
     */
    public $Type;

    /**
     * @var bool
     * Whether the expression needs current Pchp.Core.Context to be evaluated. Otherwise, the expression can be evaluated in app context or in compile time.
     */
    public $RequiresContext;

    /**
     * @var bool
     * Decides whether an expression represented by this operation should be copied if it is passed by value (assignment, return).
     */
    public $IsDeeplyCopied;

    /**
     * @return \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask
     */
    public function get_TypeRefMask() {}

    /**
     * @param \Pchp\CodeAnalysis\FlowAnalysis\TypeRefMask $value
     * @return void
     */
    public function set_TypeRefMask($value) {}

    /**
     * @return \Pchp\CodeAnalysis\Semantics\BoundAccess
     */
    public function get_Access() {}

    /**
     * @return bool
     */
    public function get_RequiresContext() {}

    /**
     * @return bool
     */
    public function get_IsDeeplyCopied() {}

}
