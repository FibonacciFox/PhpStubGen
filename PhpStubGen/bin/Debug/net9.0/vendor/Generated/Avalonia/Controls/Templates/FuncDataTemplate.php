<?php
declare(strict_types=1);

namespace Avalonia\Controls\Templates;

/**
 * Stub generated from .NET type Avalonia.Controls.Templates.FuncDataTemplate
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Builds a control for a piece of data.
 */
class FuncDataTemplate implements \Avalonia\Controls\Templates\IRecyclingDataTemplate
{
    /**
     * Checks to see if this data template matches the specified data.
     * @param \System\Object $data The data.
     * @return bool True if the data template can build a control for the data, otherwise false.
     */
    public function Match($data) {}

    /**
     * Creates or recycles a control to display the specified data.
     * @param \System\Object $data The data to display.
     * @param \Avalonia\Controls\Control $existing An optional control to recycle.
     * @return \Avalonia\Controls\Control The  control if supplied and applicable to , otherwise a new control or null.
     */
    public function Build($data, $existing) {}

    /**
     * @return \System\Type
     */
    public function GetType() {}

    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

}
