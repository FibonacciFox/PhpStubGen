<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.MultipleTypeRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * referring to multiple types.
 */
class MultipleTypeRef extends \Devsense\PHP\Syntax\Ast\TypeRef implements \Devsense\PHP\Syntax\Ast\IMultipleTypeRef
{
    /**
     * @var array
     * List of types represented by this reference.
     */
    public $MultipleTypes;

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return array
     */
    public function get_MultipleTypes() {}

}
