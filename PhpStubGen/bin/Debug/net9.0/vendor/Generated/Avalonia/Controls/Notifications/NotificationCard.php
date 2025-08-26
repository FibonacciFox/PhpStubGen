<?php
declare(strict_types=1);

namespace Avalonia\Controls\Notifications;

/**
 * Stub generated from .NET type Avalonia.Controls.Notifications.NotificationCard
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Control that represents and displays a notification.
 */
class NotificationCard extends \Avalonia\Controls\ContentControl
{
    /**
     * @var bool
     * Determines if the notification is already closing.
     */
    public $IsClosing;

    /**
     * @var bool
     * Determines if the notification is closed.
     */
    public $IsClosed;

    /**
     * @var \Avalonia\Controls\Notifications\NotificationType
     * Gets or sets the type of the notification
     */
    public $NotificationType;

    /**
     * @var \Pchp\Core\ClrEvent
     * Raised when the  has closed.
     * Use: $hook = $this->NotificationClosed->add(callable $callback);
     */
    public $NotificationClosed;

    /**
     * @param \Avalonia\Controls\Button $obj
     * @return bool
     */
    public static function GetCloseOnClick($obj) {}

    /**
     * @param \Avalonia\Controls\Button $obj
     * @param bool $value
     * @return void
     */
    public static function SetCloseOnClick($obj, $value) {}

    /**
     * Closes the .
     * @return void
     */
    public function Close() {}

}
