<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.IMatchArm
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Match expression branch (arm).
 */
interface IMatchArm extends \Devsense\PHP\Syntax\Ast\ILangElement
{
    /**
     * @property array $ConditionList List of conditions (order matters) to compare with . In case the list is empty, this arm represents the default branch.
     * @property \Devsense\PHP\Syntax\Ast\IExpression $Expression Expression to be evaluated in case one if the conditions are met.
     */
}
