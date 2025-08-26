<?php
declare(strict_types=1);

namespace Avalonia\Controls\Notifications;

/**
 * Stub generated from .NET type Avalonia.Controls.Notifications.Notification
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A notification that can be shown in a window or by the host operating system.
 */
class Notification implements \Avalonia\Controls\Notifications\INotification, \System\ComponentModel\INotifyPropertyChanged
{
    /**
     * @var string
     */
    public $Title;

    /**
     * @var string
     */
    public $Message;

    /**
     * @var \Avalonia\Controls\Notifications\NotificationType
     */
    public $Type;

    /**
     * @var \System\TimeSpan
     */
    public $Expiration;

    /**
     * @var \System\Action
     */
    public $OnClick;

    /**
     * @var \System\Action
     */
    public $OnClose;

    /**
     * @var \Pchp\Core\ClrEvent
     * Use: $hook = $this->PropertyChanged->add(callable $callback);
     */
    public $PropertyChanged;

    /**
     * @return string
     */
    public function get_Title() {}

    /**
     * @return string
     */
    public function get_Message() {}

    /**
     * @return \Avalonia\Controls\Notifications\NotificationType
     */
    public function get_Type() {}

    /**
     * @return \System\TimeSpan
     */
    public function get_Expiration() {}

    /**
     * @return \System\Action
     */
    public function get_OnClick() {}

    /**
     * @return \System\Action
     */
    public function get_OnClose() {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function add_PropertyChanged($value) {}

    /**
     * @param \System\ComponentModel\PropertyChangedEventHandler $value
     * @return void
     */
    public function remove_PropertyChanged($value) {}

}
