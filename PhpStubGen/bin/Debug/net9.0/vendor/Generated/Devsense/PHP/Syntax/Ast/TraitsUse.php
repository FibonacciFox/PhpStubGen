<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.TraitsUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents class traits usage.
 */
class TraitsUse extends \Devsense\PHP\Syntax\Ast\TypeMemberDecl
{
    /**
     * @var array
     * List of trait types to be used.
     */
    public $TraitsList;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TraitAdaptationBlock
     * List of trait adaptations modifying names of trait members. Can be null reference.
     */
    public $TraitAdaptationBlock;

    /**
     * @var int
     * Position where traits list ends.
     */
    public $HeadingEndPosition;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
