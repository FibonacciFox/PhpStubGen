<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ToggleSwitch
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A Toggle Switch control.
 */
class ToggleSwitch extends \Avalonia\Controls\Primitives\ToggleButton
{
    /**
     * @var \System\Object
     * Gets or Sets the Content that is displayed when in the On State.
     */
    public $OnContent;

    /**
     * @var \System\Object
     * Gets or Sets the Content that is displayed when in the Off State.
     */
    public $OffContent;

    /**
     * @var \Avalonia\Controls\Presenters\ContentPresenter
     */
    public $OffContentPresenter;

    /**
     * @var \Avalonia\Controls\Presenters\ContentPresenter
     */
    public $OnContentPresenter;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or Sets the  used to display the .
     */
    public $OffContentTemplate;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or Sets the  used to display the .
     */
    public $OnContentTemplate;

    /**
     * @var \Avalonia\Animation\Transitions
     * Gets or Sets the  of switching knob.
     */
    public $KnobTransitions;

}
