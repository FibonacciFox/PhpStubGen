<?php
declare(strict_types=1);

namespace Avalonia\Controls\Platform;

/**
 * Stub generated from .NET type Avalonia.Controls.Platform.MountedVolumeInfo
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Describes a Drive's properties.
 */
class MountedVolumeInfo
{
    /**
     * @var string
     */
    public $VolumeLabel;

    /**
     * @var string
     */
    public $VolumePath;

    /**
     * @var int
     */
    public $VolumeSizeBytes;

    /**
     * @param \Avalonia\Controls\Platform\MountedVolumeInfo $other
     * @return bool
     */
    public function Equals($other) {}

}
