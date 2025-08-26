<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.EchoStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents an echo statement.
 */
class EchoStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var array
     * Array of parameters - Expressions.
     */
    public $Parameters;

    /**
     * @var bool
     * Gets value indicating whether this  represents HTML code.
     */
    public $IsHtmlCode;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
