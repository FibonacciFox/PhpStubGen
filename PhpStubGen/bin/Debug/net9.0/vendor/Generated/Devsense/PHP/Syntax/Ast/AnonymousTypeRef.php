<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.AnonymousTypeRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Direct use of class name.
 */
class AnonymousTypeRef extends \Devsense\PHP\Syntax\Ast\TypeRef
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\AnonymousTypeDecl
     * Non nullable .
     */
    public $TypeDeclaration;

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
