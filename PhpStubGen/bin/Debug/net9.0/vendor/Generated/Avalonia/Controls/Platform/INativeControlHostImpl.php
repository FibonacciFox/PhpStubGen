<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.INativeControlHostImpl
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface INativeControlHostImpl
{
    /**
     * @param \Avalonia\Platform\IPlatformHandle $parent
     * @return \Avalonia\Controls\Platform\INativeControlHostDestroyableControlHandle
     */
    public function CreateDefaultChild($parent);

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @return \Avalonia\Controls\Platform\INativeControlHostControlTopLevelAttachment
     */
    public function CreateNewAttachment($handle);

    /**
     * @param \Avalonia\Platform\IPlatformHandle $handle
     * @return bool
     */
    public function IsCompatibleWith($handle);

}
