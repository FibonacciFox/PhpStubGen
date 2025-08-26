<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.SaveFileDialog
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a system dialog that prompts the user to select a location for saving a file.
 */
class SaveFileDialog extends \Avalonia\Controls\FileDialog
{
    /**
     * @var string
     * Gets or sets the default extension to be used to save the file (including the period ".").
     */
    public $DefaultExtension;

    /**
     * @return \Avalonia\Platform\Storage\FilePickerSaveOptions
     */
    public function ToFilePickerSaveOptions() {}

}
