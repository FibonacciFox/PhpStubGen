<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.TraitsUse.TraitAdaptationAlias
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Trait usage adaptation which aliases a trait member.
 */
class TraitAdaptationAlias extends \Devsense\PHP\Syntax\Ast\TraitsUse\TraitAdaptation
{
    /**
     * @var \Devsense\PHP\Syntax\NameRef
     * Optionally new member name. Can be NameRef.Invalid.
     */
    public $NewName;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
