<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.Expression
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Abstract base class for expressions.
 */
abstract class Expression extends \Devsense\PHP\Syntax\Ast\LangElement implements \Devsense\PHP\Syntax\Ast\IExpression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     * Operation represented by the expression
     */
    public $Operation;

    /**
     * @var int
     * Compressed type information used by eventual type analysis.
     */
    public $TypeInfoValue;

    /**
     * @return \Devsense\PHP\Syntax\Ast\Operations
     */
    public function get_Operation() {}

}
