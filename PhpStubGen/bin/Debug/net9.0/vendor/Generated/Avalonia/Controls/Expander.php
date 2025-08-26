<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Expander
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control with a header that has a collapsible content section.
 */
class Expander extends \Avalonia\Controls\Primitives\HeaderedContentControl
{
    /**
     * @var \Avalonia\Animation\IPageTransition
     * Gets or sets the transition used when expanding or collapsing the content.
     */
    public $ContentTransition;

    /**
     * @var \Avalonia\Controls\ExpandDirection
     * Gets or sets the direction in which the  opens.
     */
    public $ExpandDirection;

    /**
     * @var bool
     * Gets or sets a value indicating whether the content area is open and visible.
     */
    public $IsExpanded;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the content area has closed and only the header is visible.
     * Use: $hook = $this->Collapsed->add(callable $callback);
     */
    public $Collapsed;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs as the content area is closing.
     * Use: $hook = $this->Collapsing->add(callable $callback);
     */
    public $Collapsing;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs after the  has opened to display both its header and content.
     * Use: $hook = $this->Expanded->add(callable $callback);
     */
    public $Expanded;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs as the content area is opening.
     * Use: $hook = $this->Expanding->add(callable $callback);
     */
    public $Expanding;

}
