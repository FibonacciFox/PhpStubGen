<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.ContentControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Displays  according to an .
 */
class ContentControl extends \Avalonia\Controls\Primitives\TemplatedControl implements \Avalonia\Controls\IContentControl, \Avalonia\Controls\Presenters\IContentPresenterHost
{
    /**
     * @var \System\Object
     * Gets or sets the content to display.
     */
    public $Content;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the data template used to display the content of the control.
     */
    public $ContentTemplate;

    /**
     * @var \Avalonia\Controls\Presenters\ContentPresenter
     * Gets the presenter from the control's template.
     */
    public $Presenter;

    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     * Gets or sets the horizontal alignment of the content within the control.
     */
    public $HorizontalContentAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     * Gets or sets the vertical alignment of the content within the control.
     */
    public $VerticalContentAlignment;

    /**
     * @return \System\Object
     */
    public function get_Content() {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function set_Content($value) {}

    /**
     * @return \Avalonia\Controls\Templates\IDataTemplate
     */
    public function get_ContentTemplate() {}

    /**
     * @param \Avalonia\Controls\Templates\IDataTemplate $value
     * @return void
     */
    public function set_ContentTemplate($value) {}

    /**
     * @return \Avalonia\Layout\HorizontalAlignment
     */
    public function get_HorizontalContentAlignment() {}

    /**
     * @param \Avalonia\Layout\HorizontalAlignment $value
     * @return void
     */
    public function set_HorizontalContentAlignment($value) {}

    /**
     * @return \Avalonia\Layout\VerticalAlignment
     */
    public function get_VerticalContentAlignment() {}

    /**
     * @param \Avalonia\Layout\VerticalAlignment $value
     * @return void
     */
    public function set_VerticalContentAlignment($value) {}

    /**
     * Registers an  with a host control.
     * @param \Avalonia\Controls\Presenters\ContentPresenter $presenter The content presenter.
     * @return bool True if the content presenter should add its child to the logical children of the host; otherwise false.
     */
    public function RegisterContentPresenter($presenter) {}

}
