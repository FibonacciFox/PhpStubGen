<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ConstantDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ConstantDecl extends \Devsense\PHP\Syntax\Ast\LangElement
{
    /**
     * @var \Devsense\PHP\Syntax\VariableName
     * Constant name.
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $NameSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Initial value of the constant.
     */
    public $Initializer;

}
