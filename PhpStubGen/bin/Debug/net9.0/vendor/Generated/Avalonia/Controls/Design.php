<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Design
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class Design
{
    /**
     * @var bool
     */
    public static $IsDesignMode;

    /**
     * @method void SetPreviewWith(\Avalonia\Controls\ResourceDictionary $target, \Avalonia\Controls\Control $control)
     * @method \Avalonia\Controls\Control GetPreviewWith(\Avalonia\Controls\ResourceDictionary $target)
     */
    /**
     * @param \Avalonia\Controls\Control $control
     * @param float $value
     * @return void
     */
    public static function SetHeight($control, $value) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @return float
     */
    public static function GetHeight($control) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @param float $value
     * @return void
     */
    public static function SetWidth($control, $value) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @return float
     */
    public static function GetWidth($control) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @param \System\Object $value
     * @return void
     */
    public static function SetDataContext($control, $value) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @return \System\Object
     */
    public static function GetDataContext($control) {}

    /**
     * @param \Avalonia\AvaloniaObject $target
     * @param \Avalonia\Controls\Control $control
     * @return void
     */
    public static function SetPreviewWith($target, $control) {}

    /**
     * @param \Avalonia\AvaloniaObject $target
     * @return \Avalonia\Controls\Control
     */
    public static function GetPreviewWith($target) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @param \Avalonia\Styling\IStyle $value
     * @return void
     */
    public static function SetDesignStyle($control, $value) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @return \Avalonia\Styling\IStyle
     */
    public static function GetDesignStyle($control) {}

    /**
     * @param \Avalonia\Controls\Control $target
     * @param \Avalonia\Controls\Control $source
     * @return void
     */
    public static function ApplyDesignModeProperties($target, $source) {}

}
