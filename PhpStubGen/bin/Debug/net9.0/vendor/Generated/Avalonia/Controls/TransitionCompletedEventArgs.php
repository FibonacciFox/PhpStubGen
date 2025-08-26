<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TransitionCompletedEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the event arguments for .
 */
class TransitionCompletedEventArgs extends \Avalonia\Interactivity\RoutedEventArgs
{
    /**
     * @var \System\Object
     * Gets the content that was transitioned from.
     */
    public $From;

    /**
     * @var \System\Object
     * Gets the content that was transitioned to.
     */
    public $To;

    /**
     * @var bool
     * Gets whether the transition ran to completion. If false, the transition may have completed instantly or been cancelled.
     */
    public $HasRunToCompletion;

}
