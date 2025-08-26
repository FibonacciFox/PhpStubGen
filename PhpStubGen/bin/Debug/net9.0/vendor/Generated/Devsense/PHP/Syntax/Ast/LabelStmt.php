<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.LabelStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class LabelStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var string
     * Case-sensitive label.
     */
    public $Label;

    /**
     * @var \Devsense\PHP\Text\Span
     * span.
     */
    public $LabelSpan;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
