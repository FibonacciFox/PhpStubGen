<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.DirectVarUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Direct variable use - a variable or a field accessed by an identifier.
 */
abstract class DirectVarUse extends \Devsense\PHP\Syntax\Ast\SimpleVarUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\VariableName
     */
    public $VarName;

    /**
     * @method \Devsense\PHP\Syntax\Ast\DirectVarUse Create(\Devsense\PHP\Text\Span $span, \Devsense\PHP\Syntax\VariableName $varName, \Devsense\PHP\Syntax\Ast\Expression $isMemberOf)
     */
    /**
     * @param \Devsense\PHP\Text\Span $span
     * @param \Devsense\PHP\Syntax\VariableName $varName
     * @return \Devsense\PHP\Syntax\Ast\DirectVarUse
     */
    public static function Create($span, $varName) {}

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
