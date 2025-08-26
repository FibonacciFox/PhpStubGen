<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundInstanceFunctionCall
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class BoundInstanceFunctionCall extends \Pchp\CodeAnalysis\Semantics\BoundRoutineCall
{
    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Instance;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundRoutineName
     */
    public $Name;

    /**
     * @var bool
     */
    public $IsVirtual;

}
