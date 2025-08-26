<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.INativeControlHostControlTopLevelAttachment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface INativeControlHostControlTopLevelAttachment extends \System\IDisposable
{
    /**
     * @property \Avalonia\Controls\Platform\INativeControlHostImpl $AttachedTo
     */
    /**
     * @param \Avalonia\Controls\Platform\INativeControlHostImpl $host
     * @return bool
     */
    public function IsCompatibleWith($host);

    /**
     * @param \Avalonia\Size $size
     * @return void
     */
    public function HideWithSize($size);

    /**
     * @param \Avalonia\Rect $rect
     * @return void
     */
    public function ShowInBounds($rect);

}
