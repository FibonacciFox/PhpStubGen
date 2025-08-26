<?php
declare(strict_types=1);

namespace Pchp\Core\Text;

/**
 * Stub generated from .NET type Pchp.Core.Text.IMutableString
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides access to  with write access.
 */
interface IMutableString extends \Pchp\Core\IPhpArray
{
    /**
     * @property int $Length
     */
    /**
     * @param string $value
     * @return void
     */
    public function Add($value);

    /**
     * @method void Add(array $value)
     * @method void Add(\Pchp\Core\PhpString $value)
     * @method void Add(\Pchp\Core\PhpValue $value, \Pchp\Core\Context $ctx)
     */
}
