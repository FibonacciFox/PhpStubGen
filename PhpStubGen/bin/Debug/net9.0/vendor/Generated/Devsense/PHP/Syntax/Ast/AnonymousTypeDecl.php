<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.AnonymousTypeDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a class or an interface declaration.
 */
class AnonymousTypeDecl extends \Devsense\PHP\Syntax\Ast\TypeDecl
{
    /**
     * @var \Devsense\PHP\Syntax\NameRef
     * The anonymous class name as it is in PHP - "class@anonymous\0{FILENAME}{BUFFER_POINTER,X8}". Does not have span (its span is invalid).
     */
    public $Name;

    /**
     * @var \Devsense\PHP\Syntax\QualifiedName
     * Fully qualified name. Does not contain containing namespace.
     */
    public $QualifiedName;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
