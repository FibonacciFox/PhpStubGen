<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.DeclareStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DeclareStmt extends \Devsense\PHP\Syntax\Ast\Statement
{
    /**
     * @var array
     * Inner statement.
     */
    public $ConstantDeclarations;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Statement
     * Inner statement.
     */
    public $Statement;

    /**
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor
     * @return void
     */
    public function VisitMe($visitor) {}

}
