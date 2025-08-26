<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.Thumb
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Thumb extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->DragStarted->add(callable $callback);
     */
    public $DragStarted;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->DragDelta->add(callable $callback);
     */
    public $DragDelta;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->DragCompleted->add(callable $callback);
     */
    public $DragCompleted;

}
