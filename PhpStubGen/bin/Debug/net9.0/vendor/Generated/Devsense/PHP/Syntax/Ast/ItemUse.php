<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.ItemUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Access to an item of a structured variable by [] PHP operator.
 */
class ItemUse extends \Devsense\PHP\Syntax\Ast\CompoundVarUse
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $IsMemberOf;

    /**
     * @var bool
     * Whether this represents function array dereferencing.
     */
    public $IsFunctionArrayDereferencing;

    /**
     * @var bool
     * True if the array is accessed using '{}', false if using '[]'.
     */
    public $IsBraces;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Variable used as an array identifier.
     */
    public $Array;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * Expression used as an array index. A null reference means key-less array operator (write context only).
     */
    public $Index;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
