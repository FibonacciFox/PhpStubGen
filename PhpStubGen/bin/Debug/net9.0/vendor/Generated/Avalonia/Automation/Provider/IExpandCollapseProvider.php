<?php
declare(strict_types=1);

namespace Avalonia\Automation\Provider;

/**
 * Stub generated from .NET type Avalonia.Automation.Provider.IExpandCollapseProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes methods and properties to support UI Automation client access to controls that visually expand to display content and collapse to hide content.
 */
interface IExpandCollapseProvider
{
    /**
     * @property \Avalonia\Automation\ExpandCollapseState $ExpandCollapseState Gets the state, expanded or collapsed, of the control.
     * @property bool $ShowsMenu Gets a value indicating whether expanding the element shows a menu of items to the user, such as drop-down list.
     */
    /**
     * Displays all child nodes, controls, or content of the control.
     * @return void
     */
    public function Expand();

    /**
     * Hides all nodes, controls, or content that are descendants of the control.
     * @return void
     */
    public function Collapse();

}
