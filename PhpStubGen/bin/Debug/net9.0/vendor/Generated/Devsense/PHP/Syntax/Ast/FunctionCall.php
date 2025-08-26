<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.FunctionCall
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class FunctionCall extends \Devsense\PHP\Syntax\Ast\VarLikeConstructUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\CallSignature
     * Function call arguments.
     */
    public $CallSignature;

    /**
     * @var \Devsense\PHP\Text\Span
     * Position of called function name in source code.
     */
    public $NameSpan;

}
