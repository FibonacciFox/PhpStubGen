<?php
declare(strict_types=1);

namespace Avalonia\Platform\Storage;

/**
 * Stub generated from .NET type Avalonia.Platform.Storage.PickerOptions
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Common options for ,  and  methods.
 */
class PickerOptions
{
    /**
     * @var string
     * Gets or sets the text that appears in the title bar of a picker.
     */
    public $Title;

    /**
     * @var \Avalonia\Platform\Storage\IStorageFolder
     * Gets or sets the initial location where the file open picker looks for files to present to the user. Can be obtained from previously picked folder or using or .
     */
    public $SuggestedStartLocation;

    /**
     * @var string
     * Gets or sets the file name that the file picker suggests to the user.
     */
    public $SuggestedFileName;

}
