<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.PlatformHandle
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a platform-specific handle.
 */
class PlatformHandle implements \Avalonia\Platform\IPlatformHandle
{
    /**
     * @var \System\IntPtr
     * Gets the handle.
     */
    public $Handle;

    /**
     * @var string
     * Gets an optional string that describes what  represents.
     */
    public $HandleDescriptor;

    /**
     * @method bool Equals(\System\Object $obj)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \Avalonia\Platform\PlatformHandle $other
     * @return bool
     */
    public function Equals($other) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @return \System\IntPtr
     */
    public function get_Handle() {}

    /**
     * @return string
     */
    public function get_HandleDescriptor() {}

}
