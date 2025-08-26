<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.PhpVariableVisitor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Visitor implementation for a variable.
 */
class PhpVariableVisitor
{
    /**
     * @method void Accept(bool $obj)
     * @method void Accept(int $obj)
     * @method void Accept(float $obj)
     * @method void Accept(string $obj)
     * @method void Accept(\Pchp\Core\PhpString $obj)
     * @method void Accept(\Pchp\Core\PhpArray $obj)
     * @method void Accept(\Pchp\Core\PhpAlias $obj)
     */
    /**
     * @param \Pchp\Core\PhpValue $obj
     * @return void
     */
    public function Accept($obj) {}

    /**
     * @param \System\Object $obj
     * @return void
     */
    public function AcceptObject($obj) {}

    /**
     * @return void
     */
    public function AcceptNull() {}

}
