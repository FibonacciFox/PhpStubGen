<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.NumericUpDown
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Control that represents a TextBox with button spinners that allow incrementing and decrementing numeric values.
 */
class NumericUpDown extends \Avalonia\Controls\Primitives\TemplatedControl
{
    /**
     * @var bool
     * Gets or sets the ability to perform increment/decrement operations via the keyboard, button spinners, or mouse wheel.
     */
    public $AllowSpin;

    /**
     * @var \Avalonia\Controls\Location
     * Gets or sets current location of the .
     */
    public $ButtonSpinnerLocation;

    /**
     * @var bool
     * Gets or sets a value indicating whether the spin buttons should be shown.
     */
    public $ShowButtonSpinner;

    /**
     * @var bool
     * Gets or sets if the value should be clipped when minimum/maximum is reached.
     */
    public $ClipValueToMinMax;

    /**
     * @var \System\Globalization\NumberFormatInfo
     * Gets or sets the current NumberFormatInfo
     */
    public $NumberFormat;

    /**
     * @var string
     * Gets or sets the display format of the .
     */
    public $FormatString;

    /**
     * @var float
     * Gets or sets the amount in which to increment the .
     */
    public $Increment;

    /**
     * @var bool
     * Gets or sets if the control is read only.
     */
    public $IsReadOnly;

    /**
     * @var float
     * Gets or sets the maximum allowed value.
     */
    public $Maximum;

    /**
     * @var float
     * Gets or sets the minimum allowed value.
     */
    public $Minimum;

    /**
     * @var \System\Globalization\NumberStyles
     * Gets or sets the parsing style (AllowLeadingWhite, Float, AllowHexSpecifier, ...). By default, Any. Note that Hex style does not work with decimal. For hexadecimal display, use .
     */
    public $ParsingNumberStyle;

    /**
     * @var string
     * Gets or sets the formatted string representation of the value.
     */
    public $Text;

    /**
     * @var \Avalonia\Data\Converters\IValueConverter
     * Gets or sets the custom bidirectional Text-Value converter. Non-null converter overrides , providing finer control over string representation of the underlying value.
     */
    public $TextConverter;

    /**
     * @var string
     * Gets or sets the object to use as a watermark if the  is null.
     */
    public $Watermark;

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
     * @var \Avalonia\Media\TextAlignment
     * Gets or sets the  of the
     */
    public $TextAlignment;

    /**
     * @var \System\Object
     * Gets or sets custom content that is positioned on the left side of the text layout box
     */
    public $InnerLeftContent;

    /**
     * @var \System\Object
     * Gets or sets custom content that is positioned on the right side of the text layout box
     */
    public $InnerRightContent;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->Spinned->add(callable $callback);
     */
    public $Spinned;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the  changes.
     * Use: $hook = $this->ValueChanged->add(callable $callback);
     */
    public $ValueChanged;

}
