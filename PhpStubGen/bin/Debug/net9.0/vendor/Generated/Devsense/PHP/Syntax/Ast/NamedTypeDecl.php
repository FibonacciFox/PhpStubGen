<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.NamedTypeDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a class or an interface declaration.
 */
class NamedTypeDecl extends \Devsense\PHP\Syntax\Ast\TypeDecl
{
    /**
     * @var \Devsense\PHP\Syntax\NameRef
     * Name of the class.
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\Ast\NamespaceDecl
     * Gets the  containining this type, or null reference if the type is declared in a global namespace.
     */
    public $ContainingNamespace;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Fully qualified name.
     */
    public $QualifiedName;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
