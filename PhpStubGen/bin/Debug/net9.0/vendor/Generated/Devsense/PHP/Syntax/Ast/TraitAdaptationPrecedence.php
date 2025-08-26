<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.TraitsUse.TraitAdaptationPrecedence
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Trait usage adaptation specifying a member which will be preferred over specified ambiguities.
 */
class TraitAdaptationPrecedence extends \Devsense\PHP\Syntax\Ast\TraitsUse\TraitAdaptation
{
    /**
     * @var array
     * List of types which member .Item2 will be ignored.
     */
    public $IgnoredTypes;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
