<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.IndirectStFldUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Indirect static field used - a static field accessed by run-time evaluated name.
 */
class IndirectStFldUse extends \Devsense\PHP\Syntax\Ast\StaticFieldUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression that produces name of the field
     */
    public $FieldNameExpr;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $NameSpan;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
