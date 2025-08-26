<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.IMutableExperimentalAcrylicMaterial
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a mutable brush which can return an immutable clone of itself.
 */
interface IMutableExperimentalAcrylicMaterial extends \Avalonia\Media\IExperimentalAcrylicMaterial
{
    /**
     * Creates an immutable clone of the brush.
     * @return \Avalonia\Media\IExperimentalAcrylicMaterial The immutable clone.
     */
    public function ToImmutable();

}
