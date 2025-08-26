<?php
declare(strict_types=1);

namespace Avalonia\Controls\Presenters;

/**
 * Stub generated from .NET type Avalonia.Controls.Presenters.IContentPresenterHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a control which hosts a content presenter.
 */
interface IContentPresenterHost
{
    /**
     * Registers an  with a host control.
     * @param \Avalonia\Controls\Presenters\ContentPresenter $presenter The content presenter.
     * @return bool True if the content presenter should add its child to the logical children of the host; otherwise false.
     */
    public function RegisterContentPresenter($presenter);

}
