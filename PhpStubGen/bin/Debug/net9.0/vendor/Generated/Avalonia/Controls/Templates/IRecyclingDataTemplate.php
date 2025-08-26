<?php
declare(strict_types=1);

namespace Avalonia\Controls\Templates;

/**
 * Stub generated from .NET type Avalonia.Controls.Templates.IRecyclingDataTemplate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An  that supports recycling existing elements.
 */
interface IRecyclingDataTemplate extends \Avalonia\Controls\Templates\IDataTemplate
{
    /**
     * Creates or recycles a control to display the specified data.
     * @param \System\Object $data The data to display.
     * @param \Avalonia\Controls\Control $existing An optional control to recycle.
     * @return \Avalonia\Controls\Control The  control if supplied and applicable to , otherwise a new control or null.
     */
    public function Build($data, $existing);

}
