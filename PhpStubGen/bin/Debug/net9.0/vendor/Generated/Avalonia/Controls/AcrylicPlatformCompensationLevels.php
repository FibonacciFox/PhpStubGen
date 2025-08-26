<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.AcrylicPlatformCompensationLevels
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines compensation levels for the platform depending on the transparency level. It controls the base opacity level of the 'tracing paper' layer that compensates for low blur radius.
 */
class AcrylicPlatformCompensationLevels extends \System\ValueType
{
    /**
     * @var float
     */
    public $TransparentLevel;

    /**
     * @var float
     */
    public $BlurLevel;

    /**
     * @var float
     */
    public $AcrylicBlurLevel;

    /**
     * @method bool Equals(\Avalonia\Controls\AcrylicPlatformCompensationLevels $other)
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
