<?php
declare(strict_types=1);

namespace Avalonia\Controls\Notifications;

/**
 * Stub generated from .NET type Avalonia.Controls.Notifications.IManagedNotificationManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a notification manager that can show arbitrary content. Managed notification managers can show any content.
 */
interface IManagedNotificationManager extends \Avalonia\Controls\Notifications\INotificationManager
{
    /**
     * Shows a notification.
     * @param \System\Object $content The content to be displayed.
     * @return void
     */
    public function Show($content);

    /**
     * Closes a notification.
     * @param \System\Object $content The content to be closed.
     * @return void
     */
    public function Close($content);

}
