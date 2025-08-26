<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.PrimitiveTypeRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Primitive type reference.
 */
class PrimitiveTypeRef extends \Devsense\PHP\Syntax\Ast\TypeRef
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\PrimitiveTypeRef\PrimitiveType
     * Gets underlaying primitive type name.
     */
    public $PrimitiveTypeName;

    /**
     * @var \Devsense\PHP\Syntax\Name
     * The primitive type name.
     */
    public $SimpleName;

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
