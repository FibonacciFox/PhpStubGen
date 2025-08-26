<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.TranslatedTypeRef
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Direct use of class name.
 */
class TranslatedTypeRef extends \Devsense\PHP\Syntax\Ast\TypeRef implements \Devsense\PHP\Syntax\Ast\INamedTypeRef
{
    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Non nullable .
     */
    public $ClassName;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Original type reference before alias translation. Non nullable .
     */
    public $OriginalType;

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

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return \Devsense\PHP\Syntax\QualifiedName
     */
    public function get_ClassName() {}

}
