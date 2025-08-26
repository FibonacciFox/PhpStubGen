<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.DirectClassConstUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DirectClassConstUse extends \Devsense\PHP\Syntax\Ast\ClassConstUse
{
    /**
     * @var \Devsense\PHP\Syntax\VariableName
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Text\Span
     */
    public $NamePosition;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
