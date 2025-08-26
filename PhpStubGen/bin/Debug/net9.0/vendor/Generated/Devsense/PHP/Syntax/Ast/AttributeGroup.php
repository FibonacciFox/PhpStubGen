<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.AttributeGroup
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Attribute group.
 */
class AttributeGroup extends \Devsense\PHP\Syntax\Ast\LangElement implements \Devsense\PHP\Syntax\Ast\IAttributeGroup
{
    /**
     * @var array
     */
    public $Attributes;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return array
     */
    public function get_Attributes() {}

}
