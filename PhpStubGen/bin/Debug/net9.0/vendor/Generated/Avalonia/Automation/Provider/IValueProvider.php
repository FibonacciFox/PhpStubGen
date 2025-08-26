<?php
declare(strict_types=1);

namespace Avalonia\Automation\Provider;

/**
 * Stub generated from .NET type Avalonia.Automation.Provider.IValueProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes methods and properties to support access by a UI Automation client to controls that have an intrinsic value that does not span a range and that can be represented as a string.
 */
interface IValueProvider
{
    /**
     * @property bool $IsReadOnly Gets a value that indicates whether the value of a control is read-only.
     * @property string $Value Gets the value of the control.
     */
    /**
     * Sets the value of a control.
     * @param string $value The value to set. The provider is responsible for converting the value to the appropriate data type.
     * @return void
     */
    public function SetValue($value);

}
