<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.TargetTypeParam
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wraps an argument passed to callsite denotating target type of a static invocation operation (call, static field, class const).
 */
class TargetTypeParam extends \System\ValueType implements \Pchp\Core\Dynamic\ISpecialParamHolder
{
    /**
     * @return bool
     */
    public function get_IsImplicit() {}

    /**
     * Sets information to the callsite context.
     * @param \Pchp\Core\Dynamic\CallSiteContext $info
     * @param \System\Linq\Expressions\Expression $valueExpr
     * @return void
     */
    public function Process($info, $valueExpr) {}

}
