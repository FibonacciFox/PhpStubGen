<?php
declare(strict_types=1);

namespace Avalonia\Controls\Notifications;

/**
 * Stub generated from .NET type Avalonia.Controls.Notifications.INotification
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a notification that can be shown in a window or by the host operating system.
 */
interface INotification
{
    /**
     * @property string $Title Gets the Title of the notification.
     * @property string $Message Gets the notification message.
     * @property \Avalonia\Controls\Notifications\NotificationType $Type Gets the  of the notification.
     * @property \System\TimeSpan $Expiration Gets the expiration time of the notification after which it will automatically close. If the value is  then the notification will remain open until the user closes it.
     * @property \System\Action $OnClick Gets an Action to be run when the notification is clicked.
     * @property \System\Action $OnClose Gets an Action to be run when the notification is closed.
     */
}
