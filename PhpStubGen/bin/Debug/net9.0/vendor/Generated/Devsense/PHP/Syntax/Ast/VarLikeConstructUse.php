<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax\Ast;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.Ast.VarLikeConstructUse
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Common abstract base class representing all constructs that behave like a variable (L-value).
 */
abstract class VarLikeConstructUse extends \Devsense\PHP\Syntax\Ast\Expression
{
    /**
     * @var \Devsense\PHP\Syntax\Ast\Expression
     */
    public $IsMemberOf;

    /**
     * @var bool
     * Gets value indicating the object operation is null-safe (?->).
     */
    public $IsNullSafeObjectOperation;

}
