<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.DataValidationErrors
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control which displays an error notifier when there is a DataValidationError. Provides attached properties to track errors on a control
 */
class DataValidationErrors extends \Avalonia\Controls\ContentControl
{
    /**
     * @var \Avalonia\Controls\Control
     */
    public $Owner;

    /**
     * @var \Avalonia\Controls\Templates\IDataTemplate
     */
    public $ErrorTemplate;

    /**
     * @param \Avalonia\Controls\Control $control
     * @param \System\Exception $error
     * @return void
     */
    public static function SetError($control, $error) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @return void
     */
    public static function ClearErrors($control) {}

    /**
     * @param \Avalonia\Controls\Control $control
     * @return bool
     */
    public static function GetHasErrors($control) {}

}
