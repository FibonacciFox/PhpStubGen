<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ITreeNode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Basic tree node - with visitor capability and span.
 */
interface ITreeNode
{
    /**
     * @property \Devsense\PHP\Text\Span $Span Position of the element in source file.
     */
    /**
     * Implements the visitor pattern.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor);

}
