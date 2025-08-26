<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.GlobalCode
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a container for global statements.
 */
class GlobalCode extends \Devsense\PHP\Syntax\Ast\LangElement implements \Devsense\PHP\Syntax\Ast\IGlobalCode
{
    /**
     * @var array
     * Array of nodes representing statements in PHP global code
     */
    public $Statements;

    /**
     * @var \Devsense\PHP\Syntax\SourceUnit
     * Represented source unit.
     */
    public $ContainingSourceUnit;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeDecl
     */
    public $ContainingType;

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
