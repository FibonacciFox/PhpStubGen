<?php
declare(strict_types=1);

namespace Avalonia\Controls\Documents;

/**
 * Stub generated from .NET type Avalonia.Controls.Documents.Inline
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Inline element.
 */
abstract class Inline extends \Avalonia\Controls\Documents\TextElement
{
    /**
     * @var \Avalonia\Media\TextDecorationCollection
     * The TextDecorations property specifies decorations that are added to the text of an element.
     */
    public $TextDecorations;

    /**
     * @var \Avalonia\Media\BaselineAlignment
     * Describes how the baseline for a text-based element is positioned on the vertical axis, relative to the established baseline for text.
     */
    public $BaselineAlignment;

    /**
     * Gets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @return \Avalonia\Media\TextDecorationCollection The font style.
     */
    public static function GetTextDecorations($control) {}

    /**
     * Sets the value of the attached  on a control.
     * @param \Avalonia\Controls\Control $control The control.
     * @param \Avalonia\Media\TextDecorationCollection $value The property value to set.
     * @return void
     */
    public static function SetTextDecorations($control, $value) {}

}
