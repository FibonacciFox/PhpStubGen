<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.UseBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class UseBase implements \Devsense\PHP\Syntax\Ast\ITreeNode
{
    /**
     * @var \Devsense\PHP\Text\Span
     * Use position.
     */
    public $Span;

    /**
     * Implements the visitor pattern.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Text\Span
     */
    public function get_Span() {}

}
