<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.MaskedTextBox
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MaskedTextBox extends \Avalonia\Controls\TextBox
{
    /**
     * @var bool
     * Gets or sets a value indicating if the masked text box is restricted to accept only ASCII characters. Default value is false.
     */
    public $AsciiOnly;

    /**
     * @var \System\Globalization\CultureInfo
     * Gets or sets the culture information associated with the masked text box.
     */
    public $Culture;

    /**
     * @var bool
     * Gets or sets a value indicating if the prompt character is hidden when the masked text box loses focus.
     */
    public $HidePromptOnLeave;

    /**
     * @var string
     * Gets or sets the mask to apply to the TextBox.
     */
    public $Mask;

    /**
     * @var \System\ComponentModel\MaskedTextProvider
     * Gets the MaskTextProvider for the specified Mask.
     */
    public $MaskProvider;

    /**
     * @var \System\Char
     * Gets or sets the character used to represent the absence of user input in MaskedTextBox.
     */
    public $PromptChar;

    /**
     * @var bool
     * Gets or sets a value indicating if selected characters should be reset when the prompt character is pressed.
     */
    public $ResetOnPrompt;

    /**
     * @var bool
     * Gets or sets a value indicating if selected characters should be reset when the space character is pressed.
     */
    public $ResetOnSpace;

}
