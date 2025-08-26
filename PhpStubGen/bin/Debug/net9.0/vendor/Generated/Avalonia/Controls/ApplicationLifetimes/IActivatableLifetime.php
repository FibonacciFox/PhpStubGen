<?php
declare(strict_types=1);

namespace Avalonia\Controls\ApplicationLifetimes;

/**
 * Stub generated from .NET type Avalonia.Controls.ApplicationLifetimes.IActivatableLifetime
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An interface for ApplicationLifetimes where the application can be Activated and Deactivated.
 */
interface IActivatableLifetime
{
    /**
     * @property \Pchp\Core\ClrEvent $Activated An event that is raised when the application is Activated for various reasons as described by the  enumeration.
     * @property \Pchp\Core\ClrEvent $Deactivated An event that is raised when the application is Deactivated for various reasons as described by the  enumeration.
     */
    /**
     * Tells the application that it should attempt to leave its background state. For example on OSX this would be [NSApp unhide]
     * @return bool true if it was possible and the platform supports this. false otherwise
     */
    public function TryLeaveBackground();

    /**
     * Tells the application that it should attempt to enter its background state. For example on OSX this would be [NSApp hide]
     * @return bool true if it was possible and the platform supports this. false otherwise
     */
    public function TryEnterBackground();

}
