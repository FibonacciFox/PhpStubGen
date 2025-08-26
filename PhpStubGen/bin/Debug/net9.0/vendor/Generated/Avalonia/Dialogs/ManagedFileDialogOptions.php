<?php
declare(strict_types=1);

namespace Avalonia\Dialogs;

/**
 * Stub generated from .NET type Avalonia.Dialogs.ManagedFileDialogOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ManagedFileDialogOptions
{
    /**
     * @var bool
     */
    public $AllowDirectorySelection;

    /**
     * @var \Avalonia\Controls\Platform\IMountedVolumeInfoProvider
     * Allows to redefine how root volumes are populated in the dialog.
     */
    public $CustomVolumeInfoProvider;

    /**
     * @method bool Equals(\Avalonia\Dialogs\ManagedFileDialogOptions $other)
     */
    /**
     * @return string
     */
    public function ToString() {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return \Avalonia\Dialogs\ManagedFileDialogOptions
     */
    public function _Clone__() {}

}
