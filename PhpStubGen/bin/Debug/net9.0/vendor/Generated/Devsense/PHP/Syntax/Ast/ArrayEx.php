<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ArrayEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents array constructor.
 */
class ArrayEx extends \Devsense\PHP\Syntax\Ast\VarLikeConstructUse implements \Devsense\PHP\Syntax\Ast\IArrayExpression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $IsMemberOf;

    /**
     * @var bool
     * Gets value indicating the array element is in form of short syntax ([, ]).
     */
    public $IsShortSyntax;

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param array $items
     * @param bool $isShortSyntax
     * @return \Devsense\PHP\Syntax\Ast\ArrayEx
     */
    public static function CreateArray($span, $items, $isShortSyntax) {}

    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param array $items
     * @param bool $isShortSyntax
     * @return \Devsense\PHP\Syntax\Ast\ArrayEx
     */
    public static function CreateList($span, $items, $isShortSyntax) {}

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return bool
     */
    public function get_IsShortSyntax() {}

}
