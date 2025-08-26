<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Spinner
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for controls that represents controls that can spin.
 */
abstract class Spinner extends \Avalonia\Controls\ContentControl
{
    /**
     * @var \Avalonia\Controls\ValidSpinDirections
     * Gets or sets  allowed for this control.
     */
    public $ValidSpinDirection;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when spinning is initiated by the end-user.
     * Use: $hook = $this->Spin->add(callable $callback);
     */
    public $Spin;

}
