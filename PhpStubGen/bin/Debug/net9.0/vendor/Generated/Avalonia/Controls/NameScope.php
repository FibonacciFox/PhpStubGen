<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.NameScope
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements a name scope.
 */
class NameScope implements \Avalonia\Controls\INameScope
{
    /**
     * @var bool
     */
    public $IsCompleted;

    /**
     * Gets the value of the attached  on a styled element.
     * @param \Avalonia\StyledElement $styled The styled element.
     * @return \Avalonia\Controls\INameScope The value of the NameScope attached property.
     */
    public static function GetNameScope($styled) {}

    /**
     * Sets the value of the attached  on a styled element.
     * @param \Avalonia\StyledElement $styled The styled element.
     * @param \Avalonia\Controls\INameScope $value The value to set.
     * @return void
     */
    public static function SetNameScope($styled, $value) {}

    /**
     * @param string $name
     * @param \System\Object $element
     * @return void
     */
    public function Register($name, $element) {}

    /**
     * @param string $name
     * @return \System\Object
     */
    public function Find($name) {}

    /**
     * @return void
     */
    public function Complete() {}

    /**
     * @return bool
     */
    public function get_IsCompleted() {}

}
