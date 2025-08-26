<?php
declare(strict_types=1);

namespace Avalonia\Input\TextInput;

/**
 * Stub generated from .NET type Avalonia.Input.TextInput.TextInputOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class TextInputOptions
{
    /**
     * @var \Avalonia\Input\TextInput\TextInputContentType
     * The content type (mostly for determining the shape of the virtual keyboard)
     */
    public $ContentType;

    /**
     * @var \Avalonia\Input\TextInput\TextInputReturnKeyType
     * Determines what the Return key says and how it behaves.
     */
    public $ReturnKeyType;

    /**
     * @var bool
     * Text is multiline
     */
    public $Multiline;

    /**
     * @var bool
     * Text is in lower case
     */
    public $Lowercase;

    /**
     * @var bool
     * Text is in upper case
     */
    public $Uppercase;

    /**
     * @var bool
     * Automatically capitalize letters at the start of the sentence
     */
    public $AutoCapitalization;

    /**
     * @var bool
     * Text contains sensitive data like card numbers and should not be stored
     */
    public $IsSensitive;

    /**
     * @param \Avalonia\StyledElement $avaloniaObject
     * @return \Avalonia\Input\TextInput\TextInputOptions
     */
    public static function FromStyledElement($avaloniaObject) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\StyledElement $avaloniaObject The control.
     * @param \Avalonia\Input\TextInput\TextInputContentType $value The property value to set.
     * @return void
     */
    public static function SetContentType($avaloniaObject, $value) {}

    /**
     * Gets the value of the attached .
     * @param \Avalonia\StyledElement $avaloniaObject The target.
     * @return \Avalonia\Input\TextInput\TextInputContentType TextInputContentType
     */
    public static function GetContentType($avaloniaObject) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\StyledElement $avaloniaObject The control.
     * @param \Avalonia\Input\TextInput\TextInputReturnKeyType $value The property value to set.
     * @return void
     */
    public static function SetReturnKeyType($avaloniaObject, $value) {}

    /**
     * Gets the value of the attached .
     * @param \Avalonia\StyledElement $avaloniaObject The target.
     * @return \Avalonia\Input\TextInput\TextInputReturnKeyType TextInputReturnKeyType
     */
    public static function GetReturnKeyType($avaloniaObject) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\StyledElement $avaloniaObject The control.
     * @param bool $value The property value to set.
     * @return void
     */
    public static function SetMultiline($avaloniaObject, $value) {}

    /**
     * Gets the value of the attached .
     * @param \Avalonia\StyledElement $avaloniaObject The target.
     * @return bool true if multiline
     */
    public static function GetMultiline($avaloniaObject) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\StyledElement $avaloniaObject The control.
     * @param bool $value The property value to set.
     * @return void
     */
    public static function SetLowercase($avaloniaObject, $value) {}

    /**
     * Gets the value of the attached .
     * @param \Avalonia\StyledElement $avaloniaObject The target.
     * @return bool true if Lowercase
     */
    public static function GetLowercase($avaloniaObject) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\StyledElement $avaloniaObject The control.
     * @param bool $value The property value to set.
     * @return void
     */
    public static function SetUppercase($avaloniaObject, $value) {}

    /**
     * Gets the value of the attached .
     * @param \Avalonia\StyledElement $avaloniaObject The target.
     * @return bool true if Uppercase
     */
    public static function GetUppercase($avaloniaObject) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\StyledElement $avaloniaObject The control.
     * @param bool $value The property value to set.
     * @return void
     */
    public static function SetAutoCapitalization($avaloniaObject, $value) {}

    /**
     * Gets the value of the attached .
     * @param \Avalonia\StyledElement $avaloniaObject The target.
     * @return bool true if AutoCapitalization
     */
    public static function GetAutoCapitalization($avaloniaObject) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\StyledElement $avaloniaObject The control.
     * @param bool $value The property value to set.
     * @return void
     */
    public static function SetIsSensitive($avaloniaObject, $value) {}

    /**
     * Gets the value of the attached .
     * @param \Avalonia\StyledElement $avaloniaObject The target.
     * @return bool true if IsSensitive
     */
    public static function GetIsSensitive($avaloniaObject) {}

}
