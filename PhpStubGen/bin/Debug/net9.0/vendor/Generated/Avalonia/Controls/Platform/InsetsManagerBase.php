<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.InsetsManagerBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class InsetsManagerBase implements \Avalonia\Controls\Platform\IInsetsManager
{
    /**
     * @var bool
     */
    public $DisplayEdgeToEdgePreference;

    /**
     * @var bool
     */
    public $DisplayEdgeToEdge;

    /**
     * @var \Avalonia\Thickness
     */
    public $SafeAreaPadding;

    /**
     * @var bool
     */
    public $DisplaysEdgeToEdge;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->SafeAreaChanged->add(callable $callback);
     */
    public $SafeAreaChanged;

    /**
     * @return bool
     */
    public function get_DisplayEdgeToEdgePreference() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_DisplayEdgeToEdgePreference($value) {}

    /**
     * @return bool
     */
    public function get_DisplayEdgeToEdge() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_DisplayEdgeToEdge($value) {}

    /**
     * @return bool
     */
    public function get_DisplaysEdgeToEdge() {}

    /**
     * @return \Avalonia\Thickness
     */
    public function get_SafeAreaPadding() {}

}
