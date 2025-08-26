<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundNewEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Direct new expression with a constructor call.
 */
class BoundNewEx extends \Pchp\CodeAnalysis\Semantics\BoundRoutineCall
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\IBoundTypeRef
     * Instantiated class type name.
     */
    public $TypeRef;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Instance;

    /**
     * @var bool
     */
    public $IsDeeplyCopied;

}
