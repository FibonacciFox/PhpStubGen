<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.RuntimePlatformInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class RuntimePlatformInfo extends \System\ValueType
{
    /**
     * @var \Avalonia\Platform\FormFactorType
     */
    public $FormFactor;

    /**
     * @var bool
     */
    public $IsDesktop;

    /**
     * @var bool
     */
    public $IsMobile;

    /**
     * @var bool
     */
    public $IsTV;

    /**
     * @method bool Equals(\Avalonia\Platform\RuntimePlatformInfo $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

}
