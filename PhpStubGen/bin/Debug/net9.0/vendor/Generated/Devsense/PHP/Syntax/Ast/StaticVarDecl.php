<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.StaticVarDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper class. No error or warning can be caused by declaring variable as static.
 */
class StaticVarDecl extends \Devsense\PHP\Syntax\Ast\LangElement
{
    /**
     * @var \Devsense\PHP\Syntax\VariableName
     * Static variable being declared
     */
    public $Variable;

    /**
     * @var \Devsense\PHP\Text\Span
     * Span of the static variable name.
     */
    public $NameSpan;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression used to initialize static variable
     */
    public $Initializer;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
