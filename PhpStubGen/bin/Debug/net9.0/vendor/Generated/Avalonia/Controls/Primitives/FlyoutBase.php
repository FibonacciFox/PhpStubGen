<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.FlyoutBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class FlyoutBase extends \Avalonia\AvaloniaObject
{
    /**
     * @var bool
     * Gets whether this Flyout is currently Open
     */
    public $IsOpen;

    /**
     * @var \Avalonia\Controls\Control
     * Gets the Target used for showing the Flyout
     */
    public $Target;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Opened->add(callable $callback);
     */
    public $Opened;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Closed->add(callable $callback);
     */
    public $Closed;

    /**
     * @param \Avalonia\Controls\Control $element
     * @return \Avalonia\Controls\Primitives\FlyoutBase
     */
    public static function GetAttachedFlyout($element) {}

    /**
     * @param \Avalonia\Controls\Control $element
     * @param \Avalonia\Controls\Primitives\FlyoutBase $value
     * @return void
     */
    public static function SetAttachedFlyout($element, $value) {}

    /**
     * @param \Avalonia\Controls\Control $flyoutOwner
     * @return void
     */
    public static function ShowAttachedFlyout($flyoutOwner) {}

    /**
     * @param \Avalonia\Controls\Control $placementTarget
     * @return void
     */
    public function ShowAt($placementTarget) {}

    /**
     * @return void
     */
    public function Hide() {}

}
