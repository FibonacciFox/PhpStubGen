<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.GenericTypeRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Type reference constructed with generic arguments.
 */
class GenericTypeRef extends \Devsense\PHP\Syntax\Ast\TypeRef
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * List of types represented by this reference.
     */
    public $TargetType;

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
