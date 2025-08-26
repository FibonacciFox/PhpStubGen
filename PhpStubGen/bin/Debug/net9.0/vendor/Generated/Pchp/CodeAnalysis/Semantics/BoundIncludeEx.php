<?php
declare(strict_types=1);

namespace Pchp\CodeAnalysis\Semantics;

/**
 * Stub generated from .NET type Pchp.CodeAnalysis.Semantics.BoundIncludeEx
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A script inclusion.
 */
class BoundIncludeEx extends \Pchp\CodeAnalysis\Semantics\BoundRoutineCall
{
    /**
     * @var bool
     * True for include_once or require_once.
     */
    public $IsOnceSemantic;

    /**
     * @var bool
     * True for require or require_once.
     */
    public $IsRequireSemantic;

    /**
     * @var \Pchp\CodeAnalysis\Semantics\BoundExpression
     */
    public $Instance;

    /**
     * @var bool
     * Gets value indicating the target is resolved at compile time, so it will be called statically.
     */
    public $IsResolved;

    /**
     * @var \Devsense\PHP\Syntax\InclusionTypes
     * Type of inclusion, include, require, include_once, require_once.
     */
    public $InclusionType;

    /**
     * @param \Pchp\CodeAnalysis\Semantics\BoundExpression $target
     * @param \Devsense\PHP\Syntax\InclusionTypes $type
     * @return \Pchp\CodeAnalysis\Semantics\BoundIncludeEx
     */
    public function Update($target, $type) {}

}
