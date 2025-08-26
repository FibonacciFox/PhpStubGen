<?php
declare(strict_types=1);

namespace Avalonia\Automation\Provider;

/**
 * Stub generated from .NET type Avalonia.Automation.Provider.IRangeValueProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes methods and properties to support access by a UI Automation client to controls that can be set to a value within a range.
 */
interface IRangeValueProvider
{
    /**
     * @property bool $IsReadOnly Gets a value that indicates whether the value of a control is read-only.
     * @property float $Minimum Gets the minimum range value that is supported by the control.
     * @property float $Maximum Gets the maximum range value that is supported by the control.
     * @property float $Value Gets the value of the control.
     * @property float $LargeChange Gets the value that is added to or subtracted from the Value property when a large change is made, such as with the PAGE DOWN key.
     * @property float $SmallChange Gets the value that is added to or subtracted from the Value property when a small change is made, such as with an arrow key.
     */
    /**
     * Sets the value of the control.
     * @param float $value The value to set.
     * @return void
     */
    public function SetValue($value);

}
