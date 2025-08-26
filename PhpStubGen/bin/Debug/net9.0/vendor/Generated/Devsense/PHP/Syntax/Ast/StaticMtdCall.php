<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.StaticMtdCall
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class StaticMtdCall extends \Devsense\PHP\Syntax\Ast\FunctionCall
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $IsMemberOf;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     */
    public $TargetType;

}
