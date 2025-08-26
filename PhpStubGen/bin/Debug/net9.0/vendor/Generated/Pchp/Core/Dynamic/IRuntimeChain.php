<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.IRuntimeChain
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes an operation of accessing a variable/property/item in runtime. This operation will be defined by compiler and value resolved by runtime dynamically.
 */
interface IRuntimeChain
{
    /**
     * @property \Pchp\Core\Dynamic\RuntimeChainOperation $Operation Gets the operation type.
     */
    /**
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\Context $ctx
     * @param \System\Type $classContext
     * @return \Pchp\Core\PhpValue
     */
    public function GetValue($value, $ctx, $classContext);

}
