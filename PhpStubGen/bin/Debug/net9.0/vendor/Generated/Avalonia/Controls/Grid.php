<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Grid
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a flexible grid area that consists of columns and rows.
 */
class Grid extends \Avalonia\Controls\Panel
{
    /**
     * @var bool
     * ShowGridLines property.
     */
    public $ShowGridLines;

    /**
     * @var float
     * Gets or sets the size of the spacing to place between grid rows.
     */
    public $RowSpacing;

    /**
     * @var float
     * Gets or sets the size of the spacing to place between grid columns.
     */
    public $ColumnSpacing;

    /**
     * @var \Avalonia\Controls\ColumnDefinitions
     * Returns a ColumnDefinitions of column definitions.
     */
    public $ColumnDefinitions;

    /**
     * @var \Avalonia\Controls\RowDefinitions
     * Returns a RowDefinitions of row definitions.
     */
    public $RowDefinitions;

    /**
     * Helper for setting Column property on a Control.
     * @param \Avalonia\Controls\Control $element Control to set Column property on.
     * @param int $value Column property value.
     * @return void
     */
    public static function SetColumn($element, $value) {}

    /**
     * Helper for reading Column property from a Control.
     * @param \Avalonia\Controls\Control $element Control to read Column property from.
     * @return int Column property value.
     */
    public static function GetColumn($element) {}

    /**
     * Helper for setting Row property on a Control.
     * @param \Avalonia\Controls\Control $element Control to set Row property on.
     * @param int $value Row property value.
     * @return void
     */
    public static function SetRow($element, $value) {}

    /**
     * Helper for reading Row property from a Control.
     * @param \Avalonia\Controls\Control $element Control to read Row property from.
     * @return int Row property value.
     */
    public static function GetRow($element) {}

    /**
     * Helper for setting ColumnSpan property on a Control.
     * @param \Avalonia\Controls\Control $element Control to set ColumnSpan property on.
     * @param int $value ColumnSpan property value.
     * @return void
     */
    public static function SetColumnSpan($element, $value) {}

    /**
     * Helper for reading ColumnSpan property from a Control.
     * @param \Avalonia\Controls\Control $element Control to read ColumnSpan property from.
     * @return int ColumnSpan property value.
     */
    public static function GetColumnSpan($element) {}

    /**
     * Helper for setting RowSpan property on a Control.
     * @param \Avalonia\Controls\Control $element Control to set RowSpan property on.
     * @param int $value RowSpan property value.
     * @return void
     */
    public static function SetRowSpan($element, $value) {}

    /**
     * Helper for reading RowSpan property from a Control.
     * @param \Avalonia\Controls\Control $element Control to read RowSpan property from.
     * @return int RowSpan property value.
     */
    public static function GetRowSpan($element) {}

    /**
     * Helper for setting IsSharedSizeScope property on a Control.
     * @param \Avalonia\Controls\Control $element Control to set IsSharedSizeScope property on.
     * @param bool $value IsSharedSizeScope property value.
     * @return void
     */
    public static function SetIsSharedSizeScope($element, $value) {}

    /**
     * Helper for reading IsSharedSizeScope property from a Control.
     * @param \Avalonia\Controls\Control $element Control to read IsSharedSizeScope property from.
     * @return bool IsSharedSizeScope property value.
     */
    public static function GetIsSharedSizeScope($element) {}

}
