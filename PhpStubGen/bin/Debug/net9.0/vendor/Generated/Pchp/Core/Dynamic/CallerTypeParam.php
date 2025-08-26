<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.CallerTypeParam
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Wraps an argument passed to callsite denotating a caller type.
 */
class CallerTypeParam extends \System\ValueType implements \Pchp\Core\Dynamic\ISpecialParamHolder
{
    /**
     * Creates the structure.
     * @param \System\RuntimeTypeHandle $value
     * @return \Pchp\Core\Dynamic\CallerTypeParam
     */
    public static function Create($value) {}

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
