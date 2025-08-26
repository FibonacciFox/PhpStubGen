<?php
declare(strict_types=1);

namespace Avalonia\Controls\Notifications;

/**
 * Stub generated from .NET type Avalonia.Controls.Notifications.INotificationManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a notification manager that can be used to show notifications in a window or using the host operating system.
 */
interface INotificationManager
{
    /**
     * Show a notification.
     * @param \Avalonia\Controls\Notifications\INotification $notification The notification to be displayed.
     * @return void
     */
    public function Show($notification);

    /**
     * Closes a notification.
     * @param \Avalonia\Controls\Notifications\INotification $notification The notification to be closed.
     * @return void
     */
    public function Close($notification);

    /**
     * Closes all notifications.
     * @return void
     */
    public function CloseAll();

}
