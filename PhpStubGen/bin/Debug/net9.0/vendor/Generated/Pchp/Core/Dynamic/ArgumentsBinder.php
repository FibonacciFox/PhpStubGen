<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.OverloadBinder.ArgumentsBinder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Helper object managing access to arguments. Different for arguments passed as an array of values and arguments passed through callsite binder, where their count and types are known.
 */
abstract class ArgumentsBinder
{
    /**
     * Gets expression (dynamic or constant) representing arguments count.
     * @return \System\Linq\Expressions\Expression
     */
    public function BindArgsCount() {}

    /**
     * Gets argument at index bound to given parameter. The expression can be constant in case of default argument value.
     * @param int $srcarg
     * @param \System\Reflection\ParameterInfo $targetparam
     * @return \System\Linq\Expressions\Expression
     */
    public function BindArgument($srcarg, $targetparam = null) {}

    /**
     * Assigns value to
     * @param int $targetarg Target argument index.
     * @param \System\Linq\Expressions\Expression $expression Expression to be assigned to the argument.
     * @return \System\Linq\Expressions\Expression The bound assign expression.
     */
    public function BindWriteBack($targetarg, $expression) {}

    /**
     * Bind arguments to array of parameters.
     * @param int $fromarg
     * @param \System\Type $element_type
     * @return \System\Linq\Expressions\Expression
     */
    public function BindParams($fromarg, $element_type) {}

    /**
     * Gets expression representing cost of argument binding operation. The expression can be constant.
     * @param int $srcarg
     * @param \System\Type $ptype
     * @param bool $ismandatory
     * @param bool $ignorecost
     * @return \System\Linq\Expressions\Expression
     */
    public function BindCostOf($srcarg, $ptype, $ismandatory, $ignorecost) {}

    /**
     * Gets expression resulting in  or  based on actual arguments count.
     * @param int $expectedargs
     * @return \System\Linq\Expressions\Expression
     */
    public function BindCostOfTooManyArgs($expectedargs) {}

}
