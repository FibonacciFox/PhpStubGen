<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.Context.ConstsMap
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ConstsMap extends \System\ValueType
{
    /**
     * @method \Pchp\Core\Context\ConstsMap\Enumerator GetEnumerator(string $extension)
     */
    /**
     * Initializes .
     * @param \Pchp\Core\Context $ctx
     * @return \Pchp\Core\Context\ConstsMap
     */
    public static function Create($ctx) {}

    /**
     * @param string $name
     * @param \Pchp\Core\PhpValue $value
     * @param bool $ignoreCase
     * @param string $extensionName
     * @return void
     */
    public static function DefineAppConstant($name, $value, $ignoreCase, $extensionName) {}

    /**
     * @return \Pchp\Core\Context\ConstsMap\Enumerator
     */
    public function GetEnumerator() {}

}
