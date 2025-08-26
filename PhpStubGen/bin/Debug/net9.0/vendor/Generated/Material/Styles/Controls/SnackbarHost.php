<?php
declare(strict_types=1);

namespace Material\Styles\Controls;

/**
 * Stub generated from .NET type Material.Styles.Controls.SnackbarHost
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class SnackbarHost extends \Avalonia\Controls\ContentControl
{
    /**
     * @var string
     */
    public $HostName;

    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     */
    public $SnackbarHorizontalAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     */
    public $SnackbarVerticalAlignment;

    /**
     * @var int
     */
    public $SnackbarMaxCounts;

    /**
     * @method void Post(\Material\Styles\Models\SnackbarModel $model, string $targetHost, \Avalonia\Threading\DispatcherPriority $priority)
     */
    /**
     * @param string $text
     * @param string $targetHost
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return void
     */
    public static function Post($text, $targetHost, $priority) {}

    /**
     * @param \Material\Styles\Models\SnackbarModel $model
     * @param string $targetHost
     * @param \Avalonia\Threading\DispatcherPriority $priority
     * @return void
     */
    public static function Remove($model, $targetHost, $priority) {}

}
