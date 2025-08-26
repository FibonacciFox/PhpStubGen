<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.CaseItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Switch case item.
 */
class CaseItem extends \Devsense\PHP\Syntax\Ast\SwitchItem
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Value to compare with swich expression
     */
    public $CaseVal;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
