<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ActualParam
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single argument passed to .
 */
class ActualParam extends \System\ValueType implements \Devsense\PHP\Syntax\Ast\ITreeNode
{
    /**
     * @var array
     * .
     */
    public static $EmptyArray;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Argument expression.
     */
    public $Expression;

    /**
     * @var \Devsense\PHP\Text\Span
     * The parameter span.
     */
    public $Span;

    /**
     * @var bool
     * Gets value indicating the parameter is not empty ( is not a null reference).
     */
    public $Exists;

    /**
     * @var bool
     * Gets value indicating whether the parameter is prefixed by & character.
     */
    public $Ampersand;

    /**
     * @var bool
     * Gets value indicating whether the parameter is passed with ... prefix and so it has to be unpacked before passing to the function call.
     */
    public $IsUnpack;

    /**
     * @var bool
     * Flag annotating the "..." special argument making making the containing call converted to a closure.
     */
    public $IsCallableConvert;

    /**
     * @var bool
     * Gets value indicating it's a named argument.
     */
    public $IsNamedArgument;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Text\Span
     */
    public function get_Span() {}

}
