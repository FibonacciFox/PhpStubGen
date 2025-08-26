<?php
declare(strict_types=1);

namespace DialogHostAvalonia;

/**
 * Stub generated from .NET type DialogHostAvalonia.DialogClosingEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class DialogClosingEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var bool
     * Indicates if the close has already been cancelled.
     */
    public $IsCancelled;

    /**
     * @var \System\Object
     * Gets the parameter originally provided to /
     */
    public $Parameter;

    /**
     * @var \DialogHostAvalonia\DialogSession
     * Allows interaction with the current dialog session.
     */
    public $Session;

    /**
     * Cancel the close.
     * @return void
     */
    public function Cancel() {}

}
