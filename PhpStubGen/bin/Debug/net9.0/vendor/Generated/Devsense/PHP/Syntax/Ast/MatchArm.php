<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.MatchArm
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Match expression branch (arm).
 */
class MatchArm extends \Devsense\PHP\Syntax\Ast\LangElement implements \Devsense\PHP\Syntax\Ast\IMatchArm
{
    /**
     * @var bool
     * Gets value indicating this is a default branch.
     */
    public $IsDefault;

    /**
     * @var array
     * List of conditions. Cannot be null.
     */
    public $ConditionList;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression to be evaluated in case one if the conditions are met.
     */
    public $Expression;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return array
     */
    public function get_ConditionList() {}

    /**
     * @return \Devsense\PHP\Syntax\Ast\IExpression
     */
    public function get_Expression() {}

}
