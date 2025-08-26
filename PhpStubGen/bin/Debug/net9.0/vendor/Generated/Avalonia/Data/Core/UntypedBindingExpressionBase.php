<?php
declare(strict_types=1);

namespace Avalonia\Data\Core;

/**
 * Stub generated from .NET type Avalonia.Data.Core.UntypedBindingExpressionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Base class for binding expressions which produce untyped values.
 */
abstract class UntypedBindingExpressionBase extends \Avalonia\Data\BindingExpressionBase implements \Avalonia\IDescription, \Avalonia\PropertyStore\IValueEntry
{
    /**
     * @var string
     * Gets a description of the binding expression.
     */
    public $Description;

    /**
     * @var \Avalonia\Data\BindingErrorType
     * Gets the current error state of the binding expression.
     */
    public $ErrorType;

    /**
     * @var bool
     * Gets a value indicating whether data validation is enabled for the binding expression.
     */
    public $IsDataValidationEnabled;

    /**
     * @var bool
     * Gets a value indicating whether the binding expression is currently running.
     */
    public $IsRunning;

    /**
     * @var \Avalonia\Data\BindingPriority
     * Gets the priority of the binding expression.
     */
    public $Priority;

    /**
     * @var \Avalonia\AvaloniaProperty
     * Gets the  which the binding expression is targeting.
     */
    public $TargetProperty;

    /**
     * @var \System\Type
     * Gets the target type of the binding expression; that is, the type that values produced by the expression should be converted to.
     */
    public $TargetType;

    /**
     * Terminates the binding.
     * @return void
     */
    public function Dispose() {}

    /**
     * Gets the current value of the binding expression.
     * @return \System\Object The current value or  if the binding was unable to read a value.
     */
    public function GetValue() {}

    /**
     * Gets the current value of the binding expression or the default value for the target property.
     * @return \System\Object The current value or the target property default.
     */
    public function GetValueOrDefault() {}

    /**
     * Starts the binding expression following a call to .
     * @return void
     */
    public function Start() {}

    /**
     * @return string
     */
    public function get_Description() {}

    /**
     * @return \Avalonia\AvaloniaProperty
     */
    public function get_Property() {}

    /**
     * Checks whether the entry has a value, starting the entry if necessary.
     * @return bool
     */
    public function HasValue() {}

    /**
     * Called when the value entry is removed from the value store.
     * @return void
     */
    public function Unsubscribe() {}

}
