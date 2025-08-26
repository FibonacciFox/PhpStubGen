<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.HeaderedContentControl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A  with a header.
 */
class HeaderedContentControl extends \Avalonia\Controls\ContentControl implements \Avalonia\Controls\IHeadered
{
    /**
     * @var \System\Object
     * Gets or sets the header content.
     */
    public $Header;

    /**
     * @var \Avalonia\Controls\Presenters\ContentPresenter
     * Gets the header presenter from the control's template.
     */
    public $HeaderPresenter;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     * Gets or sets the data template used to display the header content of the control.
     */
    public $HeaderTemplate;

    /**
     * @return \System\Object
     */
    public function get_Header() {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function set_Header($value) {}

}
