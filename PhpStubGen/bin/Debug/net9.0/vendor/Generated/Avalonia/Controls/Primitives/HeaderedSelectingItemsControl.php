<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.HeaderedSelectingItemsControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a  with a related header.
 */
class HeaderedSelectingItemsControl extends \Avalonia\Controls\Primitives\SelectingItemsControl implements \Avalonia\Controls\Presenters\IContentPresenterHost
{
    /**
     * @var \System\Object
     * Gets or sets the content of the control's header.
     */
    public $Header;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the data template used to display the header content of the control.
     */
    public $HeaderTemplate;

    /**
     * @var \Avalonia\Controls\Presenters\ContentPresenter
     * Gets the header presenter from the control's template.
     */
    public $HeaderPresenter;

    /**
     * Registers an  with a host control.
     * @param \Avalonia\Controls\Presenters\ContentPresenter $presenter The content presenter.
     * @return bool True if the content presenter should add its child to the logical children of the host; otherwise false.
     */
    public function RegisterContentPresenter($presenter) {}

}
