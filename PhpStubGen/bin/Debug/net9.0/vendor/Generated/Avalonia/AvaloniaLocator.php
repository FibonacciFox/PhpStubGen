<?php
declare(strict_types=1);

namespace Avalonia;

/**
 * Stub generated from .NET type Avalonia.AvaloniaLocator
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class AvaloniaLocator implements \Avalonia\IAvaloniaDependencyResolver
{
    /**
     * @var \Avalonia\IAvaloniaDependencyResolver
     */
    public static $Current;

    /**
     * @var \Avalonia\AvaloniaLocator
     */
    public static $CurrentMutable;

    /**
     * @param \System\Type $t
     * @return \System\Object
     */
    public function GetService($t) {}

    /**
     * @return \System\IDisposable
     */
    public static function EnterScope() {}

}
