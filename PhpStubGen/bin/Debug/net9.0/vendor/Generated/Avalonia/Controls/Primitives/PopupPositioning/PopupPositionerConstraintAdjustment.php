<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives\PopupPositioning;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.PopupPositioning.PopupPositionerConstraintAdjustment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines how a popup position will be adjusted if the unadjusted position would result in the popup being partly constrained.
 */
class PopupPositionerConstraintAdjustment
{
    public const int None = 0;
    public const int SlideX = 1;
    public const int SlideY = 2;
    public const int FlipX = 4;
    public const int FlipY = 8;
    public const int ResizeX = 16;
    public const int ResizeY = 32;
    public const int All = 63;
}
