<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.OpenFileDialog
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a system dialog that allows the user to select one or more files to open.
 */
class OpenFileDialog extends \Avalonia\Controls\FileDialog
{
    /**
     * @var bool
     * Gets or sets a value indicating whether the user can select multiple files.
     */
    public $AllowMultiple;

    /**
     * @return \Avalonia\Platform\Storage\FilePickerOpenOptions
     */
    public function ToFilePickerOpenOptions() {}

}
