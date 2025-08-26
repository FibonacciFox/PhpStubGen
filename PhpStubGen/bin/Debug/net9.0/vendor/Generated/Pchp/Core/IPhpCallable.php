<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpCallable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An object that can be invoked dynamically.
 */
interface IPhpCallable
{
    /**
     * Invokes the callback with no arguments.
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\PhpValue
     */
    public function Invoke($ctx);

    /**
     * Gets PHP value representing the callback.
     * @return \Pchp\Core\PhpValue
     */
    public function ToPhpValue();

    /**
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8, \Pchp\Core\PhpValue $p9)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8, \Pchp\Core\PhpValue $p9, \Pchp\Core\PhpValue $p10)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8, \Pchp\Core\PhpValue $p9, \Pchp\Core\PhpValue $p10, \Pchp\Core\PhpValue $p11)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8, \Pchp\Core\PhpValue $p9, \Pchp\Core\PhpValue $p10, \Pchp\Core\PhpValue $p11, \Pchp\Core\PhpValue $p12)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8, \Pchp\Core\PhpValue $p9, \Pchp\Core\PhpValue $p10, \Pchp\Core\PhpValue $p11, \Pchp\Core\PhpValue $p12, \Pchp\Core\PhpValue $p13)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8, \Pchp\Core\PhpValue $p9, \Pchp\Core\PhpValue $p10, \Pchp\Core\PhpValue $p11, \Pchp\Core\PhpValue $p12, \Pchp\Core\PhpValue $p13, \Pchp\Core\PhpValue $p14)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, \Pchp\Core\PhpValue $p0, \Pchp\Core\PhpValue $p1, \Pchp\Core\PhpValue $p2, \Pchp\Core\PhpValue $p3, \Pchp\Core\PhpValue $p4, \Pchp\Core\PhpValue $p5, \Pchp\Core\PhpValue $p6, \Pchp\Core\PhpValue $p7, \Pchp\Core\PhpValue $p8, \Pchp\Core\PhpValue $p9, \Pchp\Core\PhpValue $p10, \Pchp\Core\PhpValue $p11, \Pchp\Core\PhpValue $p12, \Pchp\Core\PhpValue $p13, \Pchp\Core\PhpValue $p14, \Pchp\Core\PhpValue $p15)
     * @method \Pchp\Core\PhpValue Invoke(\Pchp\Core\Context $ctx, array $arguments)
     */
}
