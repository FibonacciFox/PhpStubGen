<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.IncludingEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Inclusion expression (include, require, synthetic auto-inclusion nodes).
 */
class IncludingEx extends \Devsense\PHP\Syntax\Ast\Expression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Operations
     */
    public $Operation;

    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     * An argument of the inclusion.
     */
    public $Target;

    /**
     * @var \Devsense\PHP\Syntax\InclusionTypes
     * A type of an inclusion (include, include-once, ...).
     */
    public $InclusionType;

    /**
     * @var bool
     * Whether the inclusion is conditional.
     */
    public $IsConditional;

    /**
     * Call the right Visit* method on the given Visitor object.
     * @param \Devsense\PHP\Syntax\TreeVisitor $visitor Visitor to be called.
     * @return void
     */
    public function VisitMe($visitor) {}

}
