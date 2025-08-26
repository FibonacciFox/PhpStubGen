<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.BlockStmt
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Block statement.
 */
class BlockStmt extends \Devsense\PHP\Syntax\Ast\Statement implements \Devsense\PHP\Syntax\Ast\IBlockStatement
{
    /**
     * @var \Devsense\PHP\Syntax\Tokens
     */
    public $OpeningToken;

    /**
     * @var \Devsense\PHP\Syntax\Tokens
     */
    public $ClosingToken;

    /**
     * @var array
     * Statements in block
     */
    public $Statements;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

    /**
     * @return \Devsense\PHP\Syntax\Tokens
     */
    public function get_OpeningToken() {}

    /**
     * @return \Devsense\PHP\Syntax\Tokens
     */
    public function get_ClosingToken() {}

}
