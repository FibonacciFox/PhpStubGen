<?php
declare(strict_types=1);

namespace Material\Styles\Themes;

/**
 * Stub generated from .NET type Material.Styles.Themes.Theme
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Theme implements \Material\Styles\Themes\ITheme
{
    /**
     * @var \Material\Styles\Themes\Base\IBaseTheme
     */
    public static $Light;

    /**
     * @var \Material\Styles\Themes\Base\IBaseTheme
     */
    public static $Dark;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     */
    public static $MaterialLight;

    /**
     * @var \Avalonia\Styling\ThemeVariant
     */
    public static $MaterialDark;

    /**
     * @var \Material\Colors\ColorPair
     */
    public $SecondaryLight;

    /**
     * @var \Material\Colors\ColorPair
     */
    public $SecondaryMid;

    /**
     * @var \Material\Colors\ColorPair
     */
    public $SecondaryDark;

    /**
     * @var \Material\Colors\ColorPair
     */
    public $PrimaryLight;

    /**
     * @var \Material\Colors\ColorPair
     */
    public $PrimaryMid;

    /**
     * @var \Material\Colors\ColorPair
     */
    public $PrimaryDark;

    /**
     * @var \Avalonia\Media\Color
     */
    public $ValidationError;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Background;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Paper;

    /**
     * @var \Avalonia\Media\Color
     */
    public $CardBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $ToolBarBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Body;

    /**
     * @var \Avalonia\Media\Color
     */
    public $BodyLight;

    /**
     * @var \Avalonia\Media\Color
     */
    public $ColumnHeader;

    /**
     * @var \Avalonia\Media\Color
     */
    public $CheckBoxOff;

    /**
     * @var \Avalonia\Media\Color
     */
    public $CheckBoxDisabled;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Divider;

    /**
     * @var \Avalonia\Media\Color
     */
    public $Selection;

    /**
     * @var \Avalonia\Media\Color
     */
    public $ToolForeground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $ToolBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $FlatButtonClick;

    /**
     * @var \Avalonia\Media\Color
     */
    public $FlatButtonRipple;

    /**
     * @var \Avalonia\Media\Color
     */
    public $ToolTipBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $ChipBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $SnackbarBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $SnackbarMouseOver;

    /**
     * @var \Avalonia\Media\Color
     */
    public $SnackbarRipple;

    /**
     * @var \Avalonia\Media\Color
     */
    public $TextBoxBorder;

    /**
     * @var \Avalonia\Media\Color
     */
    public $TextFieldBoxBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $TextFieldBoxHoverBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $TextFieldBoxDisabledBackground;

    /**
     * @var \Avalonia\Media\Color
     */
    public $TextAreaBorder;

    /**
     * @var \Avalonia\Media\Color
     */
    public $TextAreaInactiveBorder;

    /**
     * @var \Avalonia\Media\Color
     */
    public $DataGridRowHoverBackground;

    /**
     * @method \Material\Styles\Themes\Theme Create(\Material\Styles\Themes\Base\IBaseTheme $baseTheme, \Avalonia\Media\Color $primary, \Avalonia\Media\Color $accent)
     */
    /**
     * @param \Material\Styles\Themes\IReadOnlyTheme $readOnlyTheme
     * @return \Material\Styles\Themes\Theme
     */
    public static function Create($readOnlyTheme) {}

    /**
     * @return \Material\Colors\ColorPair
     */
    public function get_PrimaryLight() {}

    /**
     * @param \Material\Colors\ColorPair $value
     * @return void
     */
    public function set_PrimaryLight($value) {}

    /**
     * @return \Material\Colors\ColorPair
     */
    public function get_PrimaryMid() {}

    /**
     * @param \Material\Colors\ColorPair $value
     * @return void
     */
    public function set_PrimaryMid($value) {}

    /**
     * @return \Material\Colors\ColorPair
     */
    public function get_PrimaryDark() {}

    /**
     * @param \Material\Colors\ColorPair $value
     * @return void
     */
    public function set_PrimaryDark($value) {}

    /**
     * @return \Material\Colors\ColorPair
     */
    public function get_SecondaryLight() {}

    /**
     * @param \Material\Colors\ColorPair $value
     * @return void
     */
    public function set_SecondaryLight($value) {}

    /**
     * @return \Material\Colors\ColorPair
     */
    public function get_SecondaryMid() {}

    /**
     * @param \Material\Colors\ColorPair $value
     * @return void
     */
    public function set_SecondaryMid($value) {}

    /**
     * @return \Material\Colors\ColorPair
     */
    public function get_SecondaryDark() {}

    /**
     * @param \Material\Colors\ColorPair $value
     * @return void
     */
    public function set_SecondaryDark($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_ValidationError() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_ValidationError($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Background() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_Background($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Paper() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_Paper($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_CardBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_CardBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_ToolBarBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_ToolBarBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Body() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_Body($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_BodyLight() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_BodyLight($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_ColumnHeader() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_ColumnHeader($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_CheckBoxOff() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_CheckBoxOff($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_CheckBoxDisabled() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_CheckBoxDisabled($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Divider() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_Divider($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Selection() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_Selection($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_ToolForeground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_ToolForeground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_ToolBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_ToolBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_FlatButtonClick() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_FlatButtonClick($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_FlatButtonRipple() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_FlatButtonRipple($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_ToolTipBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_ToolTipBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_ChipBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_ChipBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_SnackbarBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_SnackbarBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_SnackbarMouseOver() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_SnackbarMouseOver($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_SnackbarRipple() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_SnackbarRipple($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_TextBoxBorder() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_TextBoxBorder($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_TextFieldBoxBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_TextFieldBoxBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_TextFieldBoxHoverBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_TextFieldBoxHoverBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_TextFieldBoxDisabledBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_TextFieldBoxDisabledBackground($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_TextAreaBorder() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_TextAreaBorder($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_TextAreaInactiveBorder() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_TextAreaInactiveBorder($value) {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_DataGridRowHoverBackground() {}

    /**
     * @param \Avalonia\Media\Color $value
     * @return void
     */
    public function set_DataGridRowHoverBackground($value) {}

}
