<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.MatchEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Match expression.
 */
class MatchEx extends \Devsense\PHP\Syntax\Ast\Expression implements \Devsense\PHP\Syntax\Ast\IMatchEx
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * The match value.
     */
    public $MatchValue;

    /**
     * @var array
     * The match arms.
     */
    public $MatchItems;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\IExpression
     */
    public function get_MatchValue() {}

}
