<?php
declare(strict_types=1);

namespace Avalonia\Controls\Notifications;

/**
 * Stub generated from .NET type Avalonia.Controls.Notifications.WindowNotificationManager
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An  that displays notifications in a .
 */
class WindowNotificationManager extends \Avalonia\Controls\Primitives\TemplatedControl implements \Avalonia\Controls\Notifications\IManagedNotificationManager
{
    /**
     * @var \Avalonia\Controls\Notifications\NotificationPosition
     * Defines which corner of the screen notifications can be displayed in.
     */
    public $Position;

    /**
     * @var int
     * Defines the maximum number of notifications visible at once.
     */
    public $MaxItems;

    /**
     * @method void Show(\System\Object $content)
     * @method void Close(\System\Object $content)
     */
    /**
     * @param \Avalonia\Controls\Notifications\INotification $content
     * @return void
     */
    public function Show($content) {}

    /**
     * @param \Avalonia\Controls\Notifications\INotification $notification
     * @return void
     */
    public function Close($notification) {}

    /**
     * @return void
     */
    public function CloseAll() {}

}
