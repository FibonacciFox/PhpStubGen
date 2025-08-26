<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PickerPresenterBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines the base class for Date and Time PickerPresenters
 */
abstract class PickerPresenterBase extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Confirmed->add(callable $callback);
     */
    public $Confirmed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Dismissed->add(callable $callback);
     */
    public $Dismissed;

}
