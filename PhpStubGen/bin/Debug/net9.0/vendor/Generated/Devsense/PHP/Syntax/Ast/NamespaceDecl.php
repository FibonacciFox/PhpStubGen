<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.NamespaceDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class NamespaceDecl extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var \Devsense\PHP\Syntax\QualifiedNameRef
     * Namespace name. Can be empty with invalid .
     */
    public $QualifiedName;

    /**
     * @var \Devsense\PHP\Syntax\NamingContext
     * Naming context defining aliases.
     */
    public $Naming;

    /**
     * @var bool
     */
    public $IsAnonymous;

    /**
     * @var \Devsense\PHP\Syntax\Ast\BlockStmt
     */
    public $Body;

    /**
     * @var \Devsense\PHP\Ast\DocBlock\IDocBlock
     * instance or null reference.
     */
    public $PHPDoc;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
