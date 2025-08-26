<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.GlobalConstantDecl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class GlobalConstantDecl extends \Devsense\PHP\Syntax\Ast\ConstantDecl
{
    /**
     * @var bool
     * Gets value indicating whether this global constant is declared conditionally.
     */
    public $IsConditional;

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
