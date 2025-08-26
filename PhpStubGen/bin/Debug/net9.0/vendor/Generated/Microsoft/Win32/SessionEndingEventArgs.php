<?php
declare(strict_types=1);

namespace Microsoft\Win32;

/**
 * Stub generated from .NET type Microsoft.Win32.SessionEndingEventArgs
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides data for the  event.
 */
class SessionEndingEventArgs extends \System\EventArgs
{
    /**
     * @var bool
     * Gets or sets a value indicating whether to cancel the user request to end the session.
     */
    public $Cancel;

    /**
     * @var \Microsoft\Win32\SessionEndReasons
     * Gets the reason the session is ending.
     */
    public $Reason;

}
