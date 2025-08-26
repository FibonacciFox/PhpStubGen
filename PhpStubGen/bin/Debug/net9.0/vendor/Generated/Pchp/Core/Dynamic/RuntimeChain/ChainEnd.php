<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic\RuntimeChain;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.RuntimeChain.ChainEnd
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ChainEnd extends \System\ValueType implements \Pchp\Core\Dynamic\IRuntimeChain
{
    /**
     * @param \Pchp\Core\PhpValue $value
     * @param \Pchp\Core\Context $ctx
     * @param \System\Type $classContext
     * @return \Pchp\Core\PhpValue
     */
    public function GetValue($value, $ctx, $classContext) {}

    /**
     * @return \Pchp\Core\Dynamic\RuntimeChainOperation
     */
    public function get_Operation() {}

}
