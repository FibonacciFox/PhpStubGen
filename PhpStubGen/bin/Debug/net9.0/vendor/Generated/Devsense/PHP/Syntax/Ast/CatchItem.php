<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.CatchItem
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a catch-block.
 */
class CatchItem extends \Devsense\PHP\Syntax\Ast\LangElement
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\BlockStmt
     * A block containing the list of statements contained in the catch-block.
     */
    public $Body;

    /**
     * @var \Devsense\PHP\Syntax\Ast\DirectVarUse
     * Optional. A variable where an exception is assigned in. Can be null (PHP 8.0+).
     */
    public $Variable;

    /**
     * @var \Devsense\PHP\Syntax\Ast\TypeRef
     * Optional. Catch variable type reference. Can be a multiple type reference.
     */
    public $TargetType;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
