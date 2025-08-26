<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ReservedTypeRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Primitive type reference.
 */
class ReservedTypeRef extends \Devsense\PHP\Syntax\Ast\TypeRef
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\ReservedTypeRef\ReservedType
     * Gets the reserved type.
     */
    public $Type;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return string
     */
    public function ToString() {}

}
