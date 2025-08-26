<?php
declare(strict_types=1);

namespace Avalonia\Platform;

/**
 * Stub generated from .NET type Avalonia.Platform.ICursorFactory
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICursorFactory
{
    /**
     * @param \Avalonia\Input\StandardCursorType $cursorType
     * @return \Avalonia\Platform\ICursorImpl
     */
    public function GetCursor($cursorType);

    /**
     * @param \Avalonia\Platform\IBitmapImpl $cursor
     * @param \Avalonia\PixelPoint $hotSpot
     * @return \Avalonia\Platform\ICursorImpl
     */
    public function CreateCursor($cursor, $hotSpot);

}
