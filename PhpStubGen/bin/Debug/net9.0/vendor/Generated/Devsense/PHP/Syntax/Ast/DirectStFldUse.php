<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.DirectStFldUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Direct static field uses (a static field accessed by field identifier).
 */
class DirectStFldUse extends \Devsense\PHP\Syntax\Ast\StaticFieldUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\VariableName
     * Name of static field being accessed
     */
    public $PropertyName;

    /**
     * @var \Devsense\PHP\Text\Span
     * position within AST.
     */
    public $NameSpan;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
