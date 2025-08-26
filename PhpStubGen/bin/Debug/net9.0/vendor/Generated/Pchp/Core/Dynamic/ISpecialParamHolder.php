<?php
declare(strict_types=1);

namespace Pchp\Core\Dynamic;

/**
 * Stub generated from .NET type Pchp.Core.Dynamic.ISpecialParamHolder
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Denotates a parameter that is special, provided by compiler.
 */
interface ISpecialParamHolder
{
    /**
     * @property bool $IsImplicit Gets value indicating the parameter is loaded by compiler providing context.
     */
    /**
     * Sets information to the callsite context.
     * @param \Pchp\Core\Dynamic\CallSiteContext $info
     * @param \System\Linq\Expressions\Expression $valueExpr
     * @return void
     */
    public function Process($info, $valueExpr);

}
