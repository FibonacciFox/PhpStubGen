<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.StringLiteralDereferenceEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * String literal dereferencing.
 */
class StringLiteralDereferenceEx extends \Devsense\PHP\Syntax\Ast\Expression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression representing the string value.
     */
    public $StringExpr;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression representing index in the string.
     */
    public $KeyExpr;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
