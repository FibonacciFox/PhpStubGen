<?php
declare(strict_types=1);

namespace Avalonia\Automation\Peers;

/**
 * Stub generated from .NET type Avalonia.Automation.Peers.DatePickerAutomationPeer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DatePickerAutomationPeer extends \Avalonia\Automation\Peers\ControlAutomationPeer implements \Avalonia\Automation\Provider\IValueProvider
{
    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var \Avalonia\Controls\DatePicker
     */
    public $Owner;

    /**
     * @var string
     */
    public $Value;

    /**
     * @param string $value
     * @return void
     */
    public function SetValue($value) {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return string
     */
    public function get_Value() {}

}
