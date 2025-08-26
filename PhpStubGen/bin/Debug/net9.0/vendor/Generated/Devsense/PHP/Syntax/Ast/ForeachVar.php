<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ForeachVar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a foreach-loop statement.
 */
class ForeachVar extends \Devsense\PHP\Syntax\Ast\AstNode
{
    /**
     * @var bool
     * Whether the variable is aliased.
     */
    public $Alias;

    /**
     * @var \Devsense\PHP\Syntax\Ast\VariableUse
     * The variable itself. Can be null reference if  is represented instead.
     */
    public $Variable;

    /**
     * @var \Devsense\PHP\Syntax\Ast\ArrayEx
     * PHP list expression. Can be null reference if  is represented instead.
     */
    public $List;

    /**
     * @var \Devsense\PHP\Syntax\Ast\VarLikeConstructUse
     * Inner expression representing  or .
     */
    public $Target;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of foreach variable.
     */
    public $Span;

}
